@extends('layouts.admin')
@section('title', 'Abonnements - Admin TechDepot')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-headline-xl">Abonnements</h1>
        <p class="text-on-surface-variant text-body-md mt-1">Gérez tous les abonnements de la plateforme.</p>
    </div>

    <div class="card overflow-hidden">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Atelier</th>
                        <th>Offre</th>
                        <th>Montant</th>
                        <th>Date début</th>
                        <th>Date expiration</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subscriptions as $subscription)
                        <tr class="cursor-pointer" onclick="window.location='{{ route('admin.subscription.show', $subscription) }}'">
                            <td class="font-medium">#{{ $subscription->id }}</td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-full bg-primary-100 text-primary-800 flex items-center justify-center text-xs font-bold">
                                        {{ strtoupper(substr($subscription->user->name, 0, 2)) }}
                                    </div>
                                    <span>{{ $subscription->user->name }}</span>
                                </div>
                            </td>
                            <td>{{ $subscription->plan_name }}</td>
                            <td class="font-medium">{{ number_format($subscription->amount, 0, ',', ' ') }} {{ $subscription->currency }}</td>
                            <td>{{ $subscription->starts_at?->format('d/m/Y') ?? '—' }}</td>
                            <td>{{ $subscription->ends_at?->format('d/m/Y') ?? '—' }}</td>
                            <td>
                                @php
                                    $statusClass = match($subscription->status) {
                                        'active' => 'badge-green',
                                        'expired' => 'badge-red',
                                        'pending' => 'badge-amber',
                                        default => 'badge-slate',
                                    };
                                    $statusLabel = match($subscription->status) {
                                        'active' => 'Actif',
                                        'expired' => 'Expiré',
                                        'pending' => 'En attente',
                                        default => $subscription->status,
                                    };
                                @endphp
                                <span class="{{ $statusClass }}">{{ $statusLabel }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center text-on-surface-variant">
                                Aucun abonnement trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($subscriptions->hasPages())
            <div class="px-5 py-3 border-t border-outline-variant">
                {{ $subscriptions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
