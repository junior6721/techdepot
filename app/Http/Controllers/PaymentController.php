<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $userId = auth()->id();
        $query = Payment::whereHas('deposit', fn ($q) => $q->where('user_id', $userId))
            ->with(['deposit.client']);

        $payments = $query->latest()->paginate(15);

        return view('payments.index', compact('payments'));
    }

    public function create(): View
    {
        $userId = auth()->id();
        $deposits = Deposit::where('user_id', $userId)->orderBy('depot_number')->get();

        return view('payments.create', compact('deposits'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'deposit_id' => 'required|exists:deposits,id',
            'amount' => 'required|numeric|min:0',
            'method' => 'nullable|string|max:255',
            'reference' => 'nullable|string|max:255',
        ]);

        $payment = Payment::create([
            ...$validated,
            'status' => 'completed',
            'paid_at' => now(),
        ]);

        return redirect()->route('payments.show', $payment)
            ->with('success', 'Paiement enregistré avec succès.');
    }

    public function show(Payment $payment): View
    {
        $payment->load(['deposit.client', 'deposit.device']);

        return view('payments.show', compact('payment'));
    }
}
