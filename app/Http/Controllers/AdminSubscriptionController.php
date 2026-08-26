<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminSubscriptionController extends Controller
{
    public function index(): View
    {
        $subscriptions = Subscription::with('user')->latest()->paginate(15);

        return view('admin.subscriptions.index', compact('subscriptions'));
    }

    public function show(Subscription $subscription): View
    {
        $subscription->load(['user', 'payments']);

        return view('admin.subscriptions.show', compact('subscription'));
    }

    public function offers(): View
    {
        $offers = Subscription::select('plan_name', 'amount', 'currency', 'duration_days')
            ->selectRaw('count(*) as total')
            ->groupBy('plan_name', 'amount', 'currency', 'duration_days')
            ->orderByDesc('total')
            ->get();

        return view('admin.subscriptions.offers', compact('offers'));
    }

    public function offerCreate(): View
    {
        return view('admin.subscriptions.offer-create');
    }

    public function offerStore(Request $request): RedirectResponse
    {
        $request->validate([
            'plan_name' => 'required|string|max:255',
            'amount' => 'required|integer|min:0',
            'currency' => 'required|string|max:10',
            'duration_days' => 'required|integer|min:1',
        ]);

        $existing = Subscription::where('plan_name', $request->plan_name)->first();

        if (!$existing) {
            Subscription::create([
                'user_id' => null,
                'plan_name' => $request->plan_name,
                'amount' => $request->amount,
                'currency' => $request->currency,
                'duration_days' => $request->duration_days,
                'starts_at' => now(),
                'ends_at' => now()->addDays($request->duration_days),
                'status' => 'pending',
            ]);
        }

        return redirect()->route('admin.subscriptions.offers')
            ->with('success', 'Offre créée avec succès.');
    }

    public function offerEdit($planName): View
    {
        $offer = Subscription::where('plan_name', $planName)->firstOrFail();

        return view('admin.subscriptions.offer-edit', compact('offer', 'planName'));
    }

    public function offerUpdate(Request $request, $planName): RedirectResponse
    {
        $request->validate([
            'plan_name' => 'required|string|max:255',
            'amount' => 'required|integer|min:0',
            'currency' => 'required|string|max:10',
            'duration_days' => 'required|integer|min:1',
        ]);

        Subscription::where('plan_name', $planName)->update([
            'plan_name' => $request->plan_name,
            'amount' => $request->amount,
            'currency' => $request->currency,
            'duration_days' => $request->duration_days,
        ]);

        return redirect()->route('admin.subscriptions.offers')
            ->with('success', 'Offre mise à jour avec succès.');
    }

    public function payments(Request $request): View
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

        return view('admin.subscriptions.payments', compact('payments'));
    }
}
