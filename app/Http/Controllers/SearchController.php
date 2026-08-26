<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Deposit;
use App\Models\Device;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request): JsonResponse
    {
        $query = $request->input('q', '');

        if (strlen($query) < 2) {
            return response()->json(['clients' => [], 'devices' => [], 'deposits' => []]);
        }

        $clients = Client::where('name', 'like', "%{$query}%")
            ->orWhere('phone', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->limit(10)
            ->get(['id', 'name', 'phone', 'email']);

        $devices = Device::where('brand', 'like', "%{$query}%")
            ->orWhere('model', 'like', "%{$query}%")
            ->orWhere('imei', 'like', "%{$query}%")
            ->orWhere('serial', 'like', "%{$query}%")
            ->limit(10)
            ->get(['id', 'brand', 'model', 'imei', 'serial']);

        $deposits = Deposit::where('depot_number', 'like', "%{$query}%")
            ->limit(10)
            ->get(['id', 'depot_number', 'status']);

        return response()->json([
            'clients' => $clients,
            'devices' => $devices,
            'deposits' => $deposits,
        ]);
    }
}
