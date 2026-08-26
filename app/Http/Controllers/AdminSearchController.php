<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Deposit;
use App\Models\Device;
use App\Models\SubscriptionPayment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminSearchController extends Controller
{
    public function index(Request $request): View
    {
        $query = $request->input('q', '');
        $results = [];

        if (strlen($query) >= 2) {
            $results['workshops'] = User::where('role', 'technicien')
                ->where(function ($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                        ->orWhere('email', 'like', "%{$query}%")
                        ->orWhere('phone', 'like', "%{$query}%");
                })
                ->limit(10)
                ->get();

            $results['clients'] = Client::where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('phone', 'like', "%{$query}%")
                    ->orWhere('email', 'like', "%{$query}%");
            })
                ->limit(10)
                ->get();

            $results['deposits'] = Deposit::with(['client', 'device'])
                ->where('depot_number', 'like', "%{$query}%")
                ->orWhere('probleme_declare', 'like', "%{$query}%")
                ->limit(10)
                ->get();

            $results['payments'] = SubscriptionPayment::with('user')
                ->where('reference', 'like', "%{$query}%")
                ->orWhere('transaction_id', 'like', "%{$query}%")
                ->limit(10)
                ->get();

            $results['devices'] = Device::with('client')
                ->where('brand', 'like', "%{$query}%")
                ->orWhere('model', 'like', "%{$query}%")
                ->orWhere('serial', 'like', "%{$query}%")
                ->orWhere('imei', 'like', "%{$query}%")
                ->limit(10)
                ->get();
        }

        return view('admin.search.index', compact('query', 'results'));
    }
}
