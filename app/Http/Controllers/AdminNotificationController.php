<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use App\Models\User;
use Illuminate\View\View;

class AdminNotificationController extends Controller
{
    public function index(): View
    {
        $notifications = collect();

        // Workshops expiring soon
        $expiringWorkshops = User::where('role', 'technicien')
            ->whereHas('activeSubscription', function ($q) {
                $q->where('status', 'active')
                    ->where('ends_at', '>', now())
                    ->where('ends_at', '<=', now()->addDays(7));
            })
            ->with('activeSubscription')
            ->get();

        foreach ($expiringWorkshops as $workshop) {
            $notifications->push([
                'type' => 'warning',
                'icon' => 'clock',
                'title' => 'Abonnement expirant bientôt',
                'message' => "L'abonnement de {$workshop->name} expire le {$workshop->activeSubscription->ends_at->format('d/m/Y')}.",
                'date' => $workshop->activeSubscription->ends_at,
                'link' => route('admin.workshops.show', $workshop),
            ]);
        }

        // Expired subscriptions
        $expiredSubscriptions = Subscription::where('status', 'expired')
            ->where('updated_at', '>=', now()->subDays(1))
            ->with('user')
            ->get();

        foreach ($expiredSubscriptions as $sub) {
            $notifications->push([
                'type' => 'danger',
                'icon' => 'x-circle',
                'title' => 'Abonnement expiré',
                'message' => "L'abonnement de {$sub->user->name} ({$sub->plan_name}) a expiré.",
                'date' => $sub->updated_at,
                'link' => route('admin.subscriptions.show', $sub),
            ]);
        }

        // Failed payments
        $failedPayments = SubscriptionPayment::where('status', 'failed')
            ->where('created_at', '>=', now()->subDays(7))
            ->with('user')
            ->get();

        foreach ($failedPayments as $payment) {
            $notifications->push([
                'type' => 'danger',
                'icon' => 'credit-card',
                'title' => 'Paiement échoué',
                'message' => "Paiement de {$payment->amount} {$payment->currency} échoué pour {$payment->user->name}.",
                'date' => $payment->created_at,
                'link' => route('admin.payments.index'),
            ]);
        }

        // New workshops this month
        $newWorkshops = User::where('role', 'technicien')
            ->where('created_at', '>=', now()->subDays(7))
            ->get();

        foreach ($newWorkshops as $workshop) {
            $notifications->push([
                'type' => 'info',
                'icon' => 'user-plus',
                'title' => 'Nouvel atelier',
                'message' => "Nouvel atelier enregistré : {$workshop->name}.",
                'date' => $workshop->created_at,
                'link' => route('admin.workshops.show', $workshop),
            ]);
        }

        $notifications = $notifications->sortByDesc('date')->values();

        return view('admin.notifications.index', compact('notifications'));
    }
}
