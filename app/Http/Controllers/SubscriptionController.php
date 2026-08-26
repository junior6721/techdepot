<?php

namespace App\Http\Controllers;

use App\Services\SubscriptionService;
use App\Services\FedaPayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class SubscriptionController extends Controller
{
    public function __construct(
        protected SubscriptionService $subscriptionService,
        protected FedaPayService $fedapayService,
    ) {}

    public function index(): View
    {
        $user = Auth::user();
        $activeSubscription = $user->activeSubscription()->first();
        $lastPayment = \App\Models\Payment::whereHas('deposit', fn ($q) => $q->where('user_id', $user->id))
            ->latest()->first();
        $planName = $this->subscriptionService->getPlanName();
        $price = $this->subscriptionService->getPlanPrice();
        $currency = config('subscription.currency', 'XOF');
        $duration = $this->subscriptionService->getPlanDuration();

        return view('subscription.index', compact('activeSubscription', 'lastPayment', 'planName', 'price', 'currency', 'duration'));
    }

    /**
     * Page d'activation obligatoire pour les techniciens sans abonnement.
     */
    public function required(): View
    {
        $user = Auth::user();
        $activeSubscription = $user->activeSubscription()->first();
        $planName = $this->subscriptionService->getPlanName();
        $price = $this->subscriptionService->getPlanPrice();
        $currency = config('subscription.currency', 'XOF');
        $duration = $this->subscriptionService->getPlanDuration();

        return view('subscription.required', compact('activeSubscription', 'planName', 'price', 'currency', 'duration'));
    }

    public function checkout(): View
    {
        $price = $this->subscriptionService->getPlanPrice();
        $currency = config('subscription.currency', 'XOF');
        $planName = $this->subscriptionService->getPlanName();
        $duration = $this->subscriptionService->getPlanDuration();

        return view('subscription.checkout', compact('price', 'currency', 'planName', 'duration'));
    }

    public function pay(): RedirectResponse
    {
        if (!$this->fedapayService->isAvailable()) {
            return redirect()->route('subscription.index')
                ->with('error', 'Le service de paiement n\'est pas disponible actuellement. Le SDK FedaPay n\'est pas installé. Contactez l\'administrateur.');
        }

        $user = Auth::user();

        try {
            $result = $this->subscriptionService->initiatePayment($user);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('[SUBSCRIPTION] initiatePayment exception', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);
            return redirect()->route('subscription.index')->with('error', 'Erreur lors de la création de la transaction : ' . $e->getMessage());
        }

        if (!$result || !$result['token']) {
            \Illuminate\Support\Facades\Log::warning('[SUBSCRIPTION] initiatePayment returned null', [
                'user_id' => $user->id,
                'result' => $result,
            ]);
            return redirect()->route('subscription.index')->with('error', 'Impossible de créer la transaction. Vérifiez vos clés FedaPay.');
        }

        return redirect($result['payment_url'] ?? $result['token']);
    }

    public function callback(Request $request): View|RedirectResponse
    {
        $transactionId = $request->query('transaction_id') ?? $request->query('id');

        if (!$transactionId) {
            return redirect()->route('subscription.index')->with('error', 'Callback invalide.');
        }

        $result = $this->subscriptionService->handleCallback($transactionId);

        if ($result['success']) {
            return redirect()->route('dashboard')
                ->with('success', 'Votre abonnement TechDepot Pro est maintenant actif. Toutes les fonctionnalités sont débloquées.');
        }

        return view('subscription.result', ['success' => false, 'message' => $result['message'], 'status' => 'failed']);
    }

    public function success(): View
    {
        return view('subscription.success', ['success' => true, 'message' => 'Votre abonnement a été activé !', 'subscription' => Auth::user()->activeSubscription()->first()]);
    }

    public function result(): View
    {
        return view('subscription.result', ['success' => false, 'message' => 'Le paiement a échoué.', 'status' => 'failed']);
    }

    public function history(): View
    {
        $payments = Auth::user()->subscriptions()->with('payments')->latest()->paginate(15);
        return view('subscription.history', compact('payments'));
    }
}
