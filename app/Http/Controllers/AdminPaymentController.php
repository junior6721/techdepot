<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPayment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminPaymentController extends Controller
{
    public function index(Request $request): View
    {
        $query = SubscriptionPayment::with(['user', 'subscription']);

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($workshop = $request->input('workshop')) {
            $query->where('user_id', $workshop);
        }

        if ($period = $request->input('period')) {
            switch ($period) {
                case 'today':
                    $query->whereDate('paid_at', today());
                    break;
                case 'week':
                    $query->where('paid_at', '>=', now()->startOfWeek());
                    break;
                case 'month':
                    $query->whereMonth('paid_at', now()->month)
                        ->whereYear('paid_at', now()->year);
                    break;
                case 'year':
                    $query->whereYear('paid_at', now()->year);
                    break;
            }
        }

        if ($minAmount = $request->input('min_amount')) {
            $query->where('amount', '>=', $minAmount);
        }

        if ($maxAmount = $request->input('max_amount')) {
            $query->where('amount', '<=', $maxAmount);
        }

        $payments = $query->latest('paid_at')->paginate(20)->withQueryString();

        return view('admin.payments.index', compact('payments'));
    }
}
