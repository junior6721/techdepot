<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Deposit;
use App\Models\DevicePhoto;
use App\Models\StatusHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DepositController extends Controller
{
    public function index(Request $request): View
    {
        $query = Deposit::where('user_id', auth()->id())->with(['client', 'device']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('depot_number', 'like', "%{$search}%")
                    ->orWhere('probleme_declare', 'like', "%{$search}%")
                    ->orWhereHas('client', fn ($cq) => $cq->where('name', 'like', "%{$search}%"));
            });
        }

        $deposits = $query->latest()->paginate(15);

        return view('deposits.index', compact('deposits'));
    }

    public function create(): View
    {
        $clients = Client::with('devices')->orderBy('name')->get();
        $devices = \App\Models\Device::orderBy('brand')->get();

        return view('deposits.create', compact('clients', 'devices'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'device_id' => 'required|exists:devices,id',
            'date_reception' => 'required|date',
            'etat_reception' => 'nullable|string|max:255',
            'probleme_declare' => 'required|string|max:1000',
            'accessoires' => 'nullable|array',
            'accessoires.*' => 'string|max:255',
            'photos' => 'nullable|array',
            'photos.*' => 'file|mimes:jpg,jpeg,png,webp|max:5120',
            'photo_captions' => 'nullable|array',
            'photo_captions.*' => 'nullable|string|max:500',
        ]);

        $year = now()->format('Y');
        $lastDeposit = Deposit::where('depot_number', 'like', "DEP-{$year}-%")
            ->orderByRaw("SUBSTRING(depot_number, -5) DESC")
            ->first();

        if ($lastDeposit) {
            $lastNumber = (int) substr($lastDeposit->depot_number, -5);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        $depotNumber = sprintf('DEP-%s-%05d', $year, $newNumber);

        $deposit = Deposit::create([
            ...$validated,
            'user_id' => auth()->id(),
            'depot_number' => $depotNumber,
            'status' => 'depose',
        ]);

        StatusHistory::create([
            'deposit_id' => $deposit->id,
            'from_status' => null,
            'to_status' => 'depose',
            'notes' => 'Dépôt créé',
            'changed_by' => auth()->id(),
            'changed_at' => now(),
        ]);

        if ($request->hasFile('photos')) {
            $captions = $request->input('photo_captions', []);
            foreach ($request->file('photos') as $index => $file) {
                $filename = 'deposit-' . $deposit->id . '-' . time() . '-' . $index . '.' . $file->getClientOriginalExtension();
                $file->storeAs('device-photos', $filename, 'public');
                DevicePhoto::create([
                    'deposit_id' => $deposit->id,
                    'file_path' => 'device-photos/' . $filename,
                    'type' => 'reception',
                    'caption' => $captions[$index] ?? null,
                ]);
            }
        }

        return redirect()->route('deposits.show', $deposit)
            ->with('success', 'Dépôt créé avec succès.');
    }

    public function show(Deposit $deposit): View
    {
        $deposit->load([
            'client',
            'device',
            'deviceCondition',
            'depositAccessories',
            'statusHistories',
            'documents',
            'photos',
        ]);

        return view('deposits.show', compact('deposit'));
    }

    public function edit(Deposit $deposit): View
    {
        $clients = Client::orderBy('name')->get();

        return view('deposits.edit', compact('deposit', 'clients'));
    }

    public function update(Request $request, Deposit $deposit): RedirectResponse
    {
        $validated = $request->validate([
            'client_id' => 'sometimes|exists:clients,id',
            'device_id' => 'sometimes|exists:devices,id',
            'date_reception' => 'sometimes|date',
            'etat_reception' => 'nullable|string|max:255',
            'probleme_declare' => 'sometimes|string|max:1000',
            'accessoires' => 'nullable|array',
            'accessoires.*' => 'string|max:255',
        ]);

        $deposit->update($validated);

        return redirect()->route('deposits.show', $deposit)
            ->with('success', 'Dépôt mis à jour avec succès.');
    }

    public function destroy(Deposit $deposit): RedirectResponse
    {
        $deposit->delete();

        return redirect()->route('deposits.index')
            ->with('success', 'Dépôt supprimé avec succès.');
    }

    public function updateStatus(Deposit $deposit, Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|string|in:depose,a_diagnostiquer,diagnostic,en_reparation,pret_a_recuperer,reparation_terminee,restitution_en_cours,restitue,annule',
            'notes' => 'nullable|string|max:500',
        ]);

        $previousStatus = $deposit->status;

        $deposit->update(['status' => $validated['status']]);

        StatusHistory::create([
            'deposit_id' => $deposit->id,
            'from_status' => $previousStatus,
            'to_status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
            'changed_by' => auth()->id(),
            'changed_at' => now(),
        ]);

        return redirect()->route('deposits.show', $deposit)
            ->with('success', 'Statut mis à jour avec succès.');
    }
}
