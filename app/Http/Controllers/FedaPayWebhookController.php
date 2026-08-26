<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPayment;
use App\Services\FedaPayService;
use App\Services\SubscriptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class FedaPayWebhookController extends Controller
{
    public function __construct(
        protected FedaPayService $fedapayService,
        protected SubscriptionService $subscriptionService,
    ) {}

    public function handleWebhook(Request $request): JsonResponse
    {
        $payload = $request->all();

        Log::info('[FEDAPAY_WEBHOOK] Received', [
            'event' => $payload['event'] ?? null,
            'has_transaction' => isset($payload['transaction']),
        ]);

        $event = $payload['event'] ?? null;
        $transaction = $payload['transaction'] ?? null;

        if (!$transaction || !isset($transaction['id'])) {
            Log::warning('[FEDAPAY_WEBHOOK] Missing transaction data');
            return response()->json(['error' => 'Transaction manquante'], 400);
        }

        $transactionId = $transaction['id'];
        $payment = SubscriptionPayment::where('transaction_id', $transactionId)->first();

        if (!$payment) {
            Log::warning('[FEDAPAY_WEBHOOK] Payment not found', ['transaction_id' => $transactionId]);
            return response()->json(['error' => 'Paiement introuvable'], 404);
        }

        if ($payment->status === 'approved') {
            return response()->json(['message' => 'Paiement déjà traité']);
        }

        match ($event) {
            'token.succeeded' => $this->handleTokenSucceeded($payment, $transaction),
            'token.failed' => $this->handleTokenFailed($payment, $transaction),
            default => Log::info("[FEDAPAY_WEBHOOK] Événement non géré: {$event}"),
        };

        return response()->json(['message' => 'Webhook traité']);
    }

    protected function handleTokenSucceeded(SubscriptionPayment $payment, array $transaction): void
    {
        $this->fedapayService->markPaymentApproved($payment, [
            'fedapay_status' => $transaction['status'] ?? 'approved',
            'payment_method' => $transaction['payment_method'] ?? null,
        ]);

        $subscription = $payment->subscription;

        if ($subscription && $subscription->status !== 'active') {
            $this->fedapayService->activateSubscription($subscription);
        }

        Log::info('[FEDAPAY_WEBHOOK] Paiement approuvé', [
            'payment_id' => $payment->id,
            'subscription_id' => $subscription?->id,
        ]);
    }

    protected function handleTokenFailed(SubscriptionPayment $payment, array $transaction): void
    {
        $this->subscriptionService->markPaymentFailed($payment, $transaction['status'] ?? 'failed');

        Log::info('[FEDAPAY_WEBHOOK] Paiement échoué', [
            'payment_id' => $payment->id,
            'raison' => $transaction['status'] ?? 'inconnu',
        ]);
    }
}
