<?php

namespace App\Services;

use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SubscriptionService
{
    protected FedaPayService $fedapay;

    public function __construct(FedaPayService $fedapay)
    {
        $this->fedapay = $fedapay;
    }

    /**
     * Prix du plan d'abonnement.
     *
     * @return int
     */
    public function getPlanPrice(): int
    {
        return config('subscription.price', 2000);
    }

    /**
     * Nom du plan d'abonnement.
     *
     * @return string
     */
    public function getPlanName(): string
    {
        return config('subscription.plan_name', 'TechDepot Pro');
    }

    /**
     * Durée de l'abonnement en jours.
     *
     * @return int
     */
    public function getPlanDuration(): int
    {
        return config('subscription.duration_days', 365);
    }

    /**
     * Créer un abonnement en attente.
     *
     * @param \App\Models\User $user
     * @return \App\Models\Subscription
     */
    public function createPendingSubscription(User $user): Subscription
    {
        return Subscription::create([
            'user_id' => $user->id,
            'plan_name' => $this->getPlanName(),
            'amount' => $this->getPlanPrice(),
            'currency' => config('subscription.currency', 'XOF'),
            'duration_days' => $this->getPlanDuration(),
            'status' => 'pending',
        ]);
    }

    /**
     * Initialiser le paiement d'abonnement.
     *
     * @param \App\Models\User $user
     * @return array
     */
    public function initiatePayment(User $user): ?array
    {
        $existing = $user->subscriptions()->where('status', 'pending')->latest()->first();
        if ($existing && $existing->created_at->diffInMinutes(now()) < 30) {
            $subscription = $existing;
        } else {
            $subscription = $this->createPendingSubscription($user);
        }

        $reference = $this->fedapay->generateReference();

        $transaction = $this->fedapay->createTransaction([
            'description' => "Abonnement {$this->getPlanName()} - {$this->getPlanDuration()} jours",
            'amount' => $this->getPlanPrice(),
            'currency' => config('subscription.currency', 'XOF'),
            'metadata' => [
                'user_id' => $user->id,
                'subscription_id' => $subscription->id,
                'plan' => $this->getPlanName(),
                'reference' => $reference,
            ],
        ]);

        if (!$transaction) {
            $subscription->update(['status' => 'failed']);
            return null;
        }

        $payment = SubscriptionPayment::create([
            'user_id' => $user->id,
            'subscription_id' => $subscription->id,
            'provider' => 'fedapay',
            'transaction_id' => is_object($transaction) ? ($transaction->id ?? null) : null,
            'reference' => $reference,
            'amount' => $this->getPlanPrice(),
            'currency' => config('subscription.currency', 'XOF'),
            'status' => 'pending',
            'metadata' => [
                'fedapay_transaction_id' => is_object($transaction) ? ($transaction->id ?? null) : null,
            ],
        ]);

        $subscription->update([
            'fedapay_transaction_id' => is_object($transaction) ? ($transaction->id ?? null) : null,
            'fedapay_reference' => $reference,
        ]);

        $tokenResult = $this->fedapay->generateToken($transaction);

        return [
            'subscription' => $subscription,
            'payment' => $payment,
            'transaction' => $transaction,
            'token' => is_object($tokenResult) ? ($tokenResult->token ?? null) : null,
            'payment_url' => is_object($tokenResult) ? ($tokenResult->url ?? null) : null,
        ];
    }

    /**
     * Traiter le callback de retour de FedaPay.
     *
     * @param string $transactionId
     * @return array
     */
    public function handleCallback(string $transactionId): array
    {
        $transaction = $this->fedapay->getTransaction($transactionId);
        if (!$transaction) {
            return ['success' => false, 'message' => 'Transaction introuvable'];
        }

        $payment = SubscriptionPayment::where('transaction_id', $transactionId)->first();
        if (!$payment) {
            return ['success' => false, 'message' => 'Paiement introuvable'];
        }

        if ($payment->status === 'approved') {
            return ['success' => true, 'message' => 'Paiement déjà confirmé', 'subscription' => $payment->subscription];
        }

        if ($transaction->status === 'approved') {
            $this->fedapay->markPaymentApproved($payment, [
                'fedapay_status' => $transaction->status,
                'payment_method' => $transaction->payment_method ?? null,
            ]);
            return ['success' => true, 'message' => 'Paiement confirmé', 'subscription' => $payment->subscription->fresh()];
        }

        if (in_array($transaction->status, ['declined', 'canceled', 'failed'])) {
            $this->markPaymentFailed($payment, $transaction->status);
            return ['success' => false, 'message' => 'Paiement ' . $transaction->status];
        }

        return ['success' => false, 'message' => 'Paiement en cours de confirmation'];
    }

    /**
     * Marquer un paiement comme échoué.
     *
     * @param SubscriptionPayment $payment
     * @param string $reason
     * @return void
     */
    public function markPaymentFailed(SubscriptionPayment $payment, string $reason = ''): void
    {
        $payment->update([
            'status' => 'failed',
            'metadata' => array_merge($payment->metadata ?? [], ['failure_reason' => $reason]),
        ]);

        $payment->subscription->update(['status' => 'failed']);
    }

    /**
     * Lister les abonnements avec statistiques.
     *
     * @param string $status
     * @return array
     */
    public function getSubscriptionsStats(string $status = null): array
    {
        $query = Subscription::query();

        if ($status) {
            $query->where('status', $status);
        }

        $subscriptions = $query->get();

        $stats = [
            'total' => $subscriptions->count(),
            'active' => $subscriptions->where('status', 'active')->count(),
            'expired' => $subscriptions->where('status', 'expired')->count(),
            'pending' => $subscriptions->where('status', 'pending')->count(),
            'cancelled' => $subscriptions->where('status', 'cancelled')->count(),
            'failed' => $subscriptions->where('status', 'failed')->count(),
        ];

        // Calculer le chiffre d'affaires total
        $stats['total_revenue'] = SubscriptionPayment::where('status', 'approved')
            ->sum('amount') ?? 0;

        // Calculer le chiffre d'affaires mensuel
        $stats['monthly_revenue'] = SubscriptionPayment::where('created_at', '>=', now()->subMonths(1))
            ->where('status', 'approved')
            ->sum('amount') ?? 0;

        return $stats;
    }

    /**
     * Expirer les abonnements expirés.
     *
     * @return int Nombre d'abonnements expirés
     */
    public function expireSubscriptions(): int
    {
        return $this->fedapay->expireSubscriptions();
    }
}