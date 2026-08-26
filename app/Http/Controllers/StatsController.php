<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use App\Models\Device;
use App\Models\Repair;
use App\Models\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StatsController extends Controller
{
    public function index(): View
    {
        $userId = auth()->id();
        $scope = fn ($q) => $q->where('user_id', $userId);
        $repairScope = fn ($q) => $q->whereHas('deposit', $scope);
        $clientScope = fn ($q) => $q->whereHas('deposits', $scope);

        $totalDeposits = Deposit::where('user_id', $userId)->count();

        $totalRevenue = Deposit::where('user_id', $userId)->where('payment_status', 'paid')
            ->sum('final_cost');

        $avgRepairTime = Repair::whereNotNull('end_date')
            ->whereHas('deposit', $scope)
            ->selectRaw('AVG(TIMESTAMPDIFF(DAY, start_date, end_date)) as avg_days')
            ->value('avg_days') ?? 0;

        $depositsByStatus = Deposit::where('user_id', $userId)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $revenueByMonth = Deposit::where('user_id', $userId)
            ->where('payment_status', 'paid')
            ->where('final_cost', '>', 0)
            ->select(
                DB::raw("DATE_FORMAT(date_reception, '%Y-%m') as month"),
                DB::raw('SUM(final_cost) as total')
            )
            ->groupBy('month')
            ->orderByDesc('month')
            ->limit(12)
            ->pluck('total', 'month')
            ->reverse();

        $repairsByMonth = Repair::whereHas('deposit', $scope)
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
                DB::raw('count(*) as total')
            )
            ->groupBy('month')
            ->orderByDesc('month')
            ->limit(12)
            ->pluck('total', 'month')
            ->reverse();

        $deviceTypesDistribution = Device::whereHas('deposits', $scope)
            ->select('type', DB::raw('count(*) as total'))
            ->groupBy('type')
            ->pluck('total', 'type');

        $stats = [
            'total_deposits' => $totalDeposits,
            'total_revenue' => $totalRevenue,
            'avg_repair_time' => $avgRepairTime,
            'total_clients' => Client::whereHas('deposits', $scope)->count(),
        ];

        $charts = [
            'monthly_revenue' => [
                'labels' => $revenueByMonth->keys()->toArray(),
                'data' => $revenueByMonth->values()->toArray(),
            ],
            'deposits_by_status' => [
                'labels' => $depositsByStatus->keys()->toArray(),
                'data' => $depositsByStatus->values()->toArray(),
            ],
            'device_types' => [
                'labels' => $deviceTypesDistribution->keys()->toArray(),
                'data' => $deviceTypesDistribution->values()->toArray(),
            ],
        ];

        return view('stats.index', compact('stats', 'charts'));
    }
}
