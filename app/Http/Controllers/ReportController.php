<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Deposit;
use App\Models\Payment;
use App\Models\Repair;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('reports.index');
    }

    public function generate(Request $request): View
    {
        $validated = $request->validate([
            'date_from' => 'required|date',
            'date_to' => 'required|date|after_or_equal:date_from',
        ]);

        $dateFrom = $validated['date_from'];
        $dateTo = $validated['date_to'];
        $userId = auth()->id();

        $depositsCount = Deposit::where('user_id', $userId)
            ->whereBetween('created_at', [$dateFrom, $dateTo])->count();

        $repairsCompleted = Repair::where('status', 'completed')
            ->whereHas('deposit', fn ($q) => $q->where('user_id', $userId))
            ->whereBetween('end_date', [$dateFrom, $dateTo])->count();

        $repairsTotal = Repair::whereHas('deposit', fn ($q) => $q->where('user_id', $userId))->count();

        $completionRate = $repairsTotal > 0 ? round(($repairsCompleted / $repairsTotal) * 100) : 0;

        $totalRevenue = Deposit::where('user_id', $userId)
            ->where('payment_status', 'paid')
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->sum('final_cost');

        $totalPayments = Payment::where('status', 'completed')
            ->whereHas('deposit', fn ($q) => $q->where('user_id', $userId))
            ->whereBetween('paid_at', [$dateFrom, $dateTo])
            ->sum('amount');

        $outstandingBalance = $totalRevenue - $totalPayments;

        $newClients = Client::whereHas('deposits', fn ($q) => $q->where('user_id', $userId))
            ->whereBetween('created_at', [$dateFrom, $dateTo])->count();

        $report = [
            'total_deposits' => $depositsCount,
            'total_repairs' => $repairsCompleted,
            'completed_repairs' => $repairsCompleted,
            'total_revenue' => $totalRevenue,
            'total_payments' => $totalPayments,
            'outstanding_balance' => max(0, $outstandingBalance),
            'completion_rate' => $completionRate,
            'new_clients' => $newClients,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
        ];

        return view('reports.index', compact('report'));
    }
}
