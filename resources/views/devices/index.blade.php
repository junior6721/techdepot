@extends('layouts.app')
@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold">Appareils</h1>
    <div class="card overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50"><tr><th class="px-4 py-3 text-left">Marque</th><th class="px-4 py-3 text-left">Modèle</th><th class="px-4 py-3 text-left">Type</th><th class="px-4 py-3 text-left">Client</th><th class="px-4 py-3 text-left">Actions</th></tr></thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($devices as $d)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium">{{ $d->brand }}</td>
                    <td class="px-4 py-3">{{ $d->model }}</td>
                    <td class="px-4 py-3">{{ $d->type ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $d->client->name ?? '-' }}</td>
                    <td class="px-4 py-3"><a href="{{ route('devices.show', $d) }}" class="text-primary-600 hover:underline">Voir</a></td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-6 text-center text-gray-400">Aucun appareil.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $devices->links() }}
</div>
@endsection
