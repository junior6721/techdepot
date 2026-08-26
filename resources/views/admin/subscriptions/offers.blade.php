@extends('layouts.admin')
@section('title', 'Offres d\'abonnement - Admin TechDepot')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-headline-xl">Offres d'abonnement</h1>
            <p class="text-on-surface-variant text-body-md mt-1">Gérez les offres disponibles sur la plateforme.</p>
        </div>
        <a href="{{ route('admin.subscriptions.offer.create') }}" class="btn-primary">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Créer une offre
        </a>
    </div>

    <div class="card overflow-hidden">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nom offre</th>
                        <th>Prix</th>
                        <th>Durée</th>
                        <th>Nombre souscriptions</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($offers as $offer)
                        <tr>
                            <td class="font-medium">{{ $offer->plan_name }}</td>
                            <td class="font-medium">{{ number_format($offer->amount, 0, ',', ' ') }} {{ $offer->currency }}</td>
                            <td>{{ $offer->duration_days }} jours</td>
                            <td>
                                <span class="badge-primary">{{ $offer->total }}</span>
                            </td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.subscriptions.offer.edit', $offer->plan_name) }}" class="btn-secondary text-xs px-3 py-1.5">
                                        Modifier
                                    </a>
                                    <button class="btn-secondary text-xs px-3 py-1.5" style="color: #ba1a1a; border-color: #ffdad6;">
                                        Désactiver
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center text-on-surface-variant">
                                Aucune offre configurée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
