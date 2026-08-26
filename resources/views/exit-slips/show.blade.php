@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('exit-slips.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Bon de sortie</h1>
            <p class="text-sm text-gray-500">{{ $restitution->deposit->depot_number ?? 'N/A' }}</p>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">

            <div class="card p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Informations</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-500 uppercase">Dépôt</label>
                        <p class="mt-1 text-sm font-mono font-semibold text-primary-600">{{ $restitution->deposit->depot_number ?? '—' }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 uppercase">Date de restitution</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $restitution->restitution_date ? \Carbon\Carbon::parse($restitution->restitution_date)->format('d/m/Y à H:i') : '—' }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 uppercase">Client</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $restitution->deposit->client->name ?? '—' }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 uppercase">Appareil</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $restitution->deposit->device->brand ?? '' }} {{ $restitution->deposit->device->model ?? '—' }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 uppercase">Restitué par</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $restitution->returnedBy->name ?? '—' }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 uppercase">Coût final</label>
                        <p class="mt-1 text-sm font-semibold text-gray-900">{{ number_format($restitution->deposit->final_cost ?? $restitution->deposit->estimated_cost ?? 0, 0, ',', ' ') }} FCFA</p>
                    </div>
                </div>
            </div>

            @if($restitution->notes)
            <div class="card p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-2">Notes</h2>
                <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ $restitution->notes }}</p>
            </div>
            @endif

            @if($signature)
            <div class="card p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Signature du client</h2>
                <div class="border rounded-lg p-4 bg-gray-50 text-center">
                    <img src="{{ Storage::url($signature->image_path) }}" alt="Signature" class="max-h-24 mx-auto">
                </div>
            </div>
            @endif

        </div>

        <div class="space-y-6">
            <div class="card p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Actions</h2>
                <div class="space-y-3">
                    <a href="{{ route('pdf.restitution.download', $restitution) }}" class="w-full flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Télécharger le PDF
                    </a>
                    <form action="{{ route('exit-slips.destroy', $restitution) }}" method="POST" onsubmit="return confirm('Supprimer ce bon de sortie ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full px-4 py-2 bg-red-50 text-red-600 border border-red-200 rounded-lg hover:bg-red-100 transition-colors text-sm font-medium">Supprimer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
