<?php

namespace App\Http\Controllers;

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

class AdminStatsController extends Controller
{
    public function index(): View
    {
        $totalUsers = User::count();
        $totalTechnicians = User::where('role', 'technicien')->count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalClients = Client::count();

        $totalDevices = Device::count();
        $totalDeposits = Deposit::count();
        $totalRepairs = Repair::count();
        $totalRestitutions = Restitution::count();

        $totalSubscriptions = Subscription::count();
        $activeSubscriptions = Subscription::where('status', 'active')
            ->where('ends_at', '>', now())
            ->count();
        $expiredSubscriptions = Subscription::where('status', 'expired')
            ->orWhere(function ($q) {
                $q->where('status', 'active')->where('ends_at', '<=', now());
            })
            ->count();

        $revenueTotal = SubscriptionPayment::where('status', 'approved')->sum('amount');
        $revenueMonth = SubscriptionPayment::where('status', 'approved')
            ->whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->sum('amount');
        $revenueYear = SubscriptionPayment::where('status', 'approved')
            ->whereYear('paid_at', now()->year)
            ->sum('amount');

        $totalPayments = SubscriptionPayment::count();
        $approvedPayments = SubscriptionPayment::where('status', 'approved')->count();
        $failedPayments = SubscriptionPayment::where('status', 'failed')->count();

        $depositsByStatus = Deposit::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $revenueByMonth = SubscriptionPayment::where('status', 'approved')
            ->where('paid_at', '>=', now()->subMonths(11)->startOfMonth())
            ->select(
                DB::raw("DATE_FORMAT(paid_at, '%Y-%m') as month"),
                DB::raw('sum(amount) as total')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        $depositsByDay = Deposit::where('created_at', '>=', now()->subDays(30))
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as total'))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');

        $topTechnicians = User::where('role', 'technicien')
            ->withCount('deposits')
            ->orderByDesc('deposits_count')
            ->limit(10)
            ->get();

        $stats = compact(
            'totalUsers', 'totalTechnicians', 'totalAdmins', 'totalClients',
            'totalDevices', 'totalDeposits', 'totalRepairs', 'totalRestitutions',
            'totalSubscriptions', 'activeSubscriptions', 'expiredSubscriptions',
            'revenueTotal', 'revenueMonth', 'revenueYear',
            'totalPayments', 'approvedPayments', 'failedPayments',
            'depositsByStatus', 'revenueByMonth', 'depositsByDay', 'topTechnicians'
        );

        return view('admin.stats.index', $stats);
    }
}
