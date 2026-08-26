<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use App\Models\Client;
use App\Models\SubscriptionPayment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminReportController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_deposits' => Deposit::count(),
            'total_clients' => Client::count(),
            'deposits_by_status' => Deposit::select('status', \DB::raw('count(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status'),
            'monthly_revenue' => SubscriptionPayment::where('status', 'approved')
                ->where('created_at', '>=', now()->subMonth())
                ->sum('amount'),
            'total_revenue' => SubscriptionPayment::where('status', 'approved')
                ->sum('amount'),
            'deposits_this_month' => Deposit::where('created_at', '>=', now()->startOfMonth())->count(),
            'deposits_last_month' => Deposit::whereBetween('created_at', [
                now()->subMonth()->startOfMonth(),
                now()->subMonth()->endOfMonth(),
            ])->count(),
        ];

        return view('admin.reports.index', compact('stats'));
    }

    public function generateReport(Request $request): View
    {
        $validated = $request->validate([
            'date_from' => 'required|date',
            'date_to' => 'required|date|after_or_equal:date_from',
        ]);

        $dateFrom = Carbon::parse($validated['date_from'])->startOfDay();
        $dateTo = Carbon::parse($validated['date_to'])->endOfDay();

        $deposits = Deposit::whereBetween('created_at', [$dateFrom, $dateTo])
            ->with(['client', 'device'])
            ->get();

        $report = [
            'period' => [
                'from' => $dateFrom->format('d/m/Y'),
                'to' => $dateTo->format('d/m/Y'),
            ],
            'total_deposits' => $deposits->count(),
            'by_status' => $deposits->groupBy('status')->map(fn ($d) => $d->count()),
            'revenue' => SubscriptionPayment::where('status', 'approved')
                ->whereBetween('created_at', [$dateFrom, $dateTo])
                ->sum('amount'),
            'new_clients' => Client::whereBetween('created_at', [$dateFrom, $dateTo])->count(),
            'deposits' => $deposits,
        ];

        return view('admin.reports.show', compact('report'));
    }
}
