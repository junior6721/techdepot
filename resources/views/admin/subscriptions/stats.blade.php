@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Statistiques des abonnements</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-sm font-medium text-gray-500 mb-2">Abonnements actifs</h3>
            <p class="text-3xl font-bold text-green-600">{{ $stats['active'] ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-sm font-medium text-gray-500 mb-2">Abonnements expires</h3>
            <p class="text-3xl font-bold text-red-600">{{ $stats['expired'] ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-sm font-medium text-gray-500 mb-2">Revenu total</h3>
            <p class="text-3xl font-bold text-blue-600">{{ number_format($stats['total_revenue'] ?? 0, 2) }} FCFA</p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-sm font-medium text-gray-500 mb-2">Duree moyenne</h3>
            <p class="text-3xl font-bold text-purple-600">{{ number_format($stats['avg_duration'] ?? 0, 1) }} jours</p>
        </div>
    </div>
</div>
@endsection
