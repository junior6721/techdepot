<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use App\Models\Restitution;
use App\Models\StatusHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExitSlipController extends Controller
{
    public function index(Request $request): View
    {
        $userId = auth()->id();
        $query = Restitution::whereHas('deposit', fn ($q) => $q->where('user_id', $userId))
            ->with(['deposit.client']);

        $restitutions = $query->latest()->paginate(15);

        return view('exit-slips.index', compact('restitutions'));
    }

    public function create(): View
    {
        $userId = auth()->id();
        $deposits = Deposit::where('user_id', $userId)->orderBy('depot_number')->get();

        return view('exit-slips.create', compact('deposits'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'deposit_id' => 'required|exists:deposits,id',
            'notes' => 'nullable|string|max:1000',
        ]);

        $restitution = Restitution::create([
            ...$validated,
            'restitution_date' => now(),
            'returned_by' => auth()->id(),
        ]);

        StatusHistory::create([
            'deposit_id' => $validated['deposit_id'],
            'from_status' => 'restitution_en_cours',
            'to_status' => 'restitue',
            'notes' => 'Bon de sortie créé',
            'changed_by' => auth()->id(),
            'changed_at' => now(),
        ]);

        Deposit::where('id', $validated['deposit_id'])->update(['status' => 'restitue']);

        return redirect()->route('exit-slips.show', $restitution)
            ->with('success', 'Bon de sortie créé avec succès.');
    }

    public function show(Restitution $restitution): View
    {
        $restitution->load(['deposit.client', 'deposit.device', 'deposit.repairs', 'returnedBy']);
        $signature = \App\Models\Signature::where('deposit_id', $restitution->deposit_id)->first();

        return view('exit-slips.show', compact('restitution', 'signature'));
    }

    public function destroy(Restitution $restitution): RedirectResponse
    {
        $restitution->delete();

        return redirect()->route('exit-slips.index')
            ->with('success', 'Bon de sortie supprimé avec succès.');
    }
}
