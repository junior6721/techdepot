<?php

namespace App\Services;

use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use FedaPay\FedaPay;
use FedaPay\Transaction;

class FedaPayService
{
    protected bool $available = false;

    public function __construct()
    {
        if (class_exists(FedaPay::class)) {
            FedaPay::setApiKey(config('fedapay.secret_key'));
            FedaPay::setEnvironment(config('fedapay.environment', 'sandbox'));
            FedaPay::setCaBundlePath('C:/xampp/apache/bin/curl-ca-bundle.crt');
            FedaPay::setVerifySslCerts(true);
            $this->available = true;
        }
    }

    public function isAvailable(): bool
    {
        return $this->available;
    }

    public function generateReference(): string
    {
        if ($this->available) {
            return 'REF-' . strtoupper(uniqid()) . '-' . time();
        }
        return 'REF-' . strtoupper(uniqid());
    }

    public function createTransaction(array $data): ?Transaction
    {
        if (!$this->available) {
            return null;
        }

        try {
            $params = [
                'description' => $data['description'] ?? 'Paiement TechDepot',
                'amount' => (int) $data['amount'],
                'callback_url' => route('subscription.callback'),
            ];

            if (isset($data['currency'])) {
                $params['currency'] = ['iso' => $data['currency']];
            } else {
                $params['currency'] = ['iso' => 'XOF'];
            }

            if (!empty($data['metadata'])) {
                $params['metadata'] = $data['metadata'];
            }

            return Transaction::create($params);
        } catch (\Exception $e) {
            Log::error('[FEDAPAY] createTransaction failed', [
                'error' => $e->getMessage(),
                'params' => $data,
            ]);
            return null;
        }
    }

    public function generateToken(Transaction $transaction): ?object
    {
        if (!$this->available) {
            return null;
        }

        try {
            return $transaction->generateToken();
        } catch (\Exception $e) {
            Log::error('[FEDAPAY] generateToken failed', ['error' => $e->getMessage()]);
            return null;
        }
    }

    public function getTransaction(string $transactionId): ?Transaction
    {
        if (!$this->available) {
            return null;
        }

        try {
            return Transaction::retrieve($transactionId);
        } catch (\Exception $e) {
            Log::error('[FEDAPAY] getTransaction failed', ['error' => $e->getMessage()]);
            return null;
        }
    }

    public function handleWebhook(array $payload): array
    {
        $transaction = $payload['transaction'] ?? null;
        if (!$transaction) {
            return ['success' => false, 'message' => 'Transaction introuvable'];
        }

        $transactionId = $transaction['id'] ?? null;
        if (!$transactionId) {
            return ['success' => false, 'message' => 'ID de transaction manquant'];
        }

        $payment = SubscriptionPayment::where('transaction_id', $transactionId)->first();
        if (!$payment) {
            return ['success' => false, 'message' => 'Paiement introuvable'];
        }

        if ($payment->status === 'approved') {
            return ['success' => true, 'message' => 'Paiement déjà confirmé', 'subscription' => $payment->subscription];
        }

        if (($transaction['status'] ?? '') === 'approved') {
            $this->markPaymentApproved($payment, [
                'fedapay_status' => $transaction['status'],
                'payment_method' => $transaction['payment_method'] ?? null,
            ]);
            return ['success' => true, 'message' => 'Paiement confirmé', 'subscription' => $payment->subscription->fresh()];
        }

        return ['success' => false, 'message' => 'Paiement en cours de confirmation'];
    }

    public function markPaymentApproved(SubscriptionPayment $payment, array $data = []): bool
    {
        $payment->update([
            'status' => 'approved',
            'paid_at' => now(),
            'payment_method' => $data['payment_method'] ?? null,
            'metadata' => array_merge($payment->metadata ?? [], $data),
        ]);

        return $this->activateSubscription($payment->subscription);
    }

    public function activateSubscription(Subscription $subscription): bool
    {
        return DB::transaction(function () use ($subscription) {
            $user = $subscription->user;
            $now = Carbon::now();

            $activeSub = $user->subscriptions()
                ->where('status', 'active')
                ->where('ends_at', '>', $now)
                ->latest('ends_at')
                ->first();

            if ($activeSub) {
                $newStart = $activeSub->ends_at->copy();
                $newEnd = $activeSub->ends_at->copy()->addDays($subscription->duration_days);
            } else {
                $newStart = $now;
                $newEnd = $now->copy()->addDays($subscription->duration_days);
            }

            $subscription->update([
                'status' => 'active',
                'starts_at' => $newStart,
                'ends_at' => $newEnd,
            ]);

            $subscription->payments()
                ->where('status', 'pending')
                ->update([
                    'status' => 'approved',
                    'paid_at' => now(),
                ]);

            Log::info('[SUBSCRIPTION] Activated', [
                'user_id' => $user->id,
                'subscription_id' => $subscription->id,
                'starts_at' => $newStart->toDateTimeString(),
                'ends_at' => $newEnd->toDateTimeString(),
            ]);

            return true;
        });
    }

    public function expireSubscriptions(): int
    {
        $expired = Subscription::where('status', 'active')
            ->where('ends_at', '<=', now())
            ->update(['status' => 'expired']);

        if ($expired > 0) {
            Log::info("[SUBSCRIPTION] {$expired} subscriptions expired");
        }

        return $expired;
    }
}
