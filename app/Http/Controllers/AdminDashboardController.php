<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Client;
use App\Models\Deposit;
use App\Models\Device;
use App\Models\Repair;
use App\Models\Restitution;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Support\Facades\Schema;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $hasStatusColumn = Schema::hasColumn('users', 'status');

        // Ateliers (Workshops)
        $totalWorkshops = User::where('role', 'technicien')->count();
        $activeWorkshops = User::where('role', 'technicien')
            ->whereHas('activeSubscription', fn ($q) => $q->where('status', 'active')->where('ends_at', '>', now()))
            ->count();
        $suspendedWorkshops = $hasStatusColumn
            ? User::where('role', 'technicien')->where('status', 'suspended')->count()
            : 0;
        $expiredWorkshops = User::where('role', 'technicien')
            ->whereHas('subscriptions', function ($q) {
                $q->where('status', 'expired')
                    ->orWhere(function ($q2) {
                        $q2->where('status', 'active')->where('ends_at', '<=', now());
                    });
            })
            ->count();
        $newWorkshopsThisMonth = User::where('role', 'technicien')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Utilisateurs
        $totalUsers = User::count();
        $totalTechnicians = User::where('role', 'technicien')->count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalClients = Client::count();

        // Appareils & Dépôts
        $totalDevices = Device::count();
        $totalDeposits = Deposit::count();
        $depositsToday = Deposit::whereDate('created_at', today())->count();
        $totalRepairs = Repair::count();
        $totalRestitutions = Restitution::count();

        // Abonnements
        $activeSubscriptions = Subscription::where('status', 'active')
            ->where('ends_at', '>', now())
            ->count();
        $expiredSubscriptions = Subscription::where('status', 'expired')
            ->orWhere(function ($q) {
                $q->where('status', 'active')->where('ends_at', '<=', now());
            })
            ->count();
        $expiringSoonSubscriptions = Subscription::where('status', 'active')
            ->where('ends_at', '>', now())
            ->where('ends_at', '<=', now()->addDays(7))
            ->count();
        $newSubscriptionsThisMonth = Subscription::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        $renewals = Subscription::where('status', 'active')
            ->whereColumn('created_at', '!=', 'starts_at')
            ->count();

        // Revenus
        $revenueToday = SubscriptionPayment::where('status', 'approved')
            ->whereDate('paid_at', today())
            ->sum('amount');
        $revenueMonth = SubscriptionPayment::where('status', 'approved')
            ->whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->sum('amount');
        $revenueYear = SubscriptionPayment::where('status', 'approved')
            ->whereYear('paid_at', now()->year)
            ->sum('amount');
        $revenueTotal = SubscriptionPayment::where('status', 'approved')
            ->sum('amount');
        $successfulPayments = SubscriptionPayment::where('status', 'approved')->count();
        $failedPayments = SubscriptionPayment::where('status', 'failed')->count();

        // Alertes
        $newWorkshopsAlert = User::where('role', 'technicien')
            ->where('created_at', '>=', now()->subHours(24))
            ->count();
        $expiredSubscriptionsAlert = $expiredSubscriptions;
        $expiringSoonAlert = $expiringSoonSubscriptions;
        $failedPaymentsAlert = SubscriptionPayment::where('status', 'failed')
            ->where('created_at', '>=', now()->subDays(7))
            ->count();
        $suspendedAccountsAlert = $suspendedWorkshops;

        // Graphs & Lists
        $depositsByStatus = Deposit::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $depositsByDay = Deposit::where('created_at', '>=', now()->subDays(7))
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as total'))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');

        $revenueByMonth = SubscriptionPayment::where('status', 'approved')
            ->where('paid_at', '>=', now()->subMonths(11)->startOfMonth())
            ->select(
                DB::raw("DATE_FORMAT(paid_at, '%Y-%m') as month"),
                DB::raw('sum(amount) as total')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        $recentActivity = ActivityLog::with('user')->latest()->limit(10)->get();
        $recentDeposits = Deposit::with(['client', 'device', 'user'])->latest()->limit(5)->get();

        $stats = [
            // Ateliers
            'total_workshops' => $totalWorkshops,
            'active_workshops' => $activeWorkshops,
            'suspended_workshops' => $suspendedWorkshops,
            'expired_workshops' => $expiredWorkshops,
            'new_workshops_this_month' => $newWorkshopsThisMonth,

            // Utilisateurs
            'total_users' => $totalUsers,
            'total_technicians' => $totalTechnicians,
            'total_admins' => $totalAdmins,
            'total_clients' => $totalClients,

            // Appareils & Dépôts
            'total_devices' => $totalDevices,
            'total_deposits' => $totalDeposits,
            'deposits_today' => $depositsToday,
            'total_repairs' => $totalRepairs,
            'total_restitutions' => $totalRestitutions,

            // Abonnements
            'active_subscriptions' => $activeSubscriptions,
            'expired_subscriptions' => $expiredSubscriptions,
            'expiring_soon_subscriptions' => $expiringSoonSubscriptions,
            'new_subscriptions_this_month' => $newSubscriptionsThisMonth,
            'renewals' => $renewals,

            // Revenus
            'revenue_today' => $revenueToday,
            'revenue_month' => $revenueMonth,
            'revenue_year' => $revenueYear,
            'revenue_total' => $revenueTotal,
            'successful_payments' => $successfulPayments,
            'failed_payments' => $failedPayments,

            // Alertes
            'new_workshops_alert' => $newWorkshopsAlert,
            'expired_subscriptions_alert' => $expiredSubscriptionsAlert,
            'expiring_soon_alert' => $expiringSoonAlert,
            'failed_payments_alert' => $failedPaymentsAlert,
            'suspended_accounts_alert' => $suspendedAccountsAlert,
        ];

        return view('admin.dashboard', compact(
            'stats',
            'depositsByStatus',
            'depositsByDay',
            'revenueByMonth',
            'recentActivity',
            'recentDeposits'
        ));
    }
}
