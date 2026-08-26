<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminFedaPayController extends Controller
{
    public function index(Request $request): View
    {
        $query = ActivityLog::with('user')
            ->where('action', 'like', 'fedapay.%')
            ->orWhere('action', 'like', 'payment.webhook%')
            ->orWhere('action', 'like', 'payment.%')
            ->where('properties->provider', 'fedapay');

        if ($status = $request->input('status')) {
            $query->where('properties->status', $status);
        }

        if ($period = $request->input('period')) {
            switch ($period) {
                case 'today':
                    $query->whereDate('created_at', today());
                    break;
                case 'week':
                    $query->where('created_at', '>=', now()->startOfWeek());
                    break;
                case 'month':
                    $query->whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year);
                    break;
            }
        }

        $events = $query->latest()->paginate(30)->withQueryString();

        return view('admin.fedapay.index', compact('events'));
    }
}
