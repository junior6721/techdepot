<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use App\Models\Repair;
use App\Models\StatusHistory;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RepairController extends Controller
{
    public function index(Request $request): View
    {
        $userId = auth()->id();
        $query = Repair::whereHas('deposit', fn ($q) => $q->where('user_id', $userId))
            ->with(['deposit.client', 'technician']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('deposit', fn ($dq) => $dq->where('depot_number', 'like', "%{$search}%"))
                    ->orWhereHas('deposit.client', fn ($cq) => $cq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($technicianId = $request->input('technician_id')) {
            $query->where('technician_id', $technicianId);
        }

        $repairs = $query->latest()->paginate(15);
        $technicians = User::where('role', 'technicien')->orderBy('name')->get();

        return view('repairs.index', compact('repairs', 'technicians'));
    }

    public function create(): View
    {
        $userId = auth()->id();
        $deposits = Deposit::where('user_id', $userId)->orderBy('depot_number')->get();

        return view('repairs.create', compact('deposits'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'deposit_id' => 'required|exists:deposits,id',
            'notes' => 'nullable|string|max:1000',
        ]);

        $repair = Repair::create([
            ...$validated,
            'technician_id' => auth()->id(),
            'start_date' => now(),
            'status' => 'en_cours',
        ]);

        return redirect()->route('repairs.show', $repair)
            ->with('success', 'Réparation créée avec succès.');
    }

    public function show(Repair $repair): View
    {
        $repair->load(['deposit.client', 'deposit.device', 'deposit.photos', 'technician', 'technicalNotes.technician']);

        return view('repairs.show', compact('repair'));
    }

    public function edit(Repair $repair): View
    {
        $userId = auth()->id();
        $deposits = Deposit::where('user_id', $userId)->orderBy('depot_number')->get();

        return view('repairs.edit', compact('repair', 'deposits'));
    }

    public function update(Request $request, Repair $repair): RedirectResponse
    {
        $validated = $request->validate([
            'deposit_id' => 'sometimes|exists:deposits,id',
            'notes' => 'nullable|string|max:1000',
        ]);

        $repair->update($validated);

        return redirect()->route('repairs.show', $repair)
            ->with('success', 'Réparation mise à jour avec succès.');
    }

    public function destroy(Repair $repair): RedirectResponse
    {
        $repair->delete();

        return redirect()->route('repairs.index')
            ->with('success', 'Réparation supprimée avec succès.');
    }

    public function updateStatus(Repair $repair, Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|string|in:diagnostic,waiting_part,in_progress,quality_check,completed,ready',
            'notes' => 'nullable|string|max:500',
        ]);

        $previousStatus = $repair->status;

        $repair->update([
            'status' => $validated['status'],
            'end_date' => in_array($validated['status'], ['completed', 'ready']) ? now() : $repair->end_date,
        ]);

        StatusHistory::create([
            'deposit_id' => $repair->deposit_id,
            'from_status' => $previousStatus,
            'to_status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
            'changed_by' => auth()->id(),
            'changed_at' => now(),
        ]);

        return redirect()->route('repairs.show', $repair)
            ->with('success', 'Statut de la réparation mis à jour avec succès.');
    }
}
