<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Deposit;
use App\Models\Client;
use App\Models\Repair;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $now = now();
        $userId = $user->id;

        $totalDeposits = Deposit::where('user_id', $userId)->count();
        $inRepair = Deposit::where('user_id', $userId)->where('status', 'en_reparation')->count();
        $waitingDiag = Deposit::where('user_id', $userId)->where('status', 'a_diagnostiquer')->count();
        $completed = Deposit::where('user_id', $userId)->whereIn('status', ['restitue', 'reparation_terminee'])->count();
        $totalClients = Client::whereHas('deposits', fn ($q) => $q->where('user_id', $userId))->count();
        $todayDeposits = Deposit::where('user_id', $userId)->whereDate('date_reception', $now->toDateString())->count();
        $totalRevenue = Deposit::where('user_id', $userId)->where('payment_status', 'paid')->sum('final_cost');

        $recentDeposits = Deposit::where('user_id', $userId)->with(['client', 'device', 'user'])
            ->latest()
            ->take(5)
            ->get();

        $recentRepairs = Repair::whereHas('deposit', fn ($q) => $q->where('user_id', $userId))
            ->with(['deposit.client', 'deposit.device', 'technician'])
            ->latest()
            ->take(5)
            ->get();

        $depositsByStatus = Deposit::where('user_id', $userId)
            ->select('status', \DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $depositsByDay = Deposit::where('user_id', $userId)
            ->where('created_at', '>=', $now->copy()->subDays(7))
            ->select(\DB::raw('DATE(created_at) as day'), \DB::raw('count(*) as total'))
            ->groupBy('day')
            ->pluck('total', 'day');

        return view('dashboard', compact(
            'totalDeposits', 'inRepair', 'waitingDiag', 'completed',
            'totalClients', 'todayDeposits', 'totalRevenue',
            'recentDeposits', 'recentRepairs', 'depositsByStatus', 'depositsByDay'
        ));
    }
}
