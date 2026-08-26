@extends('layouts.app')
@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold">{{ $device->brand }} {{ $device->model }}</h1>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="card p-6 space-y-2">
            <div class="text-sm"><span class="text-gray-500">Marque:</span> <span class="font-medium">{{ $device->brand }}</span></div>
            <div class="text-sm"><span class="text-gray-500">Modèle:</span> <span class="font-medium">{{ $device->model }}</span></div>
            <div class="text-sm"><span class="text-gray-500">Type:</span> <span class="font-medium">{{ $device->type ?? '-' }}</span></div>
            <div class="text-sm"><span class="text-gray-500">Série:</span> <span class="font-medium">{{ $device->serial ?? '-' }}</span></div>
            <div class="text-sm"><span class="text-gray-500">IMEI:</span> <span class="font-medium">{{ $device->imei ?? '-' }}</span></div>
            <div class="text-sm"><span class="text-gray-500">Client:</span> <span class="font-medium">{{ $device->client->name ?? '-' }}</span></div>
        </div>
        <div class="card p-6">
            <h2 class="font-bold mb-3">Dépôts liés</h2>
            @forelse($device->deposits as $dep)
                <div class="flex justify-between text-sm py-1 border-b">
                    <span>{{ $dep->depot_number }}</span>
                    <span class="badge-blue">{{ $dep->status }}</span>
                </div>
            @empty
                <p class="text-sm text-gray-400">Aucun dépôt.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
