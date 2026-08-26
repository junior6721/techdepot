@extends('layouts.admin')
@section('title', 'Détail abonnement - Admin TechDepot')

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.subscriptions') }}" class="text-primary-600 hover:text-primary-800 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div>
            <h1 class="text-headline-xl">Détail abonnement #{{ $subscription->id }}</h1>
            <p class="text-on-surface-variant text-body-md mt-1">Informations complètes et historique des paiements.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="card p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="section-title">Informations abonnement</h2>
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
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <p class="text-body-sm text-on-surface-variant mb-1">Atelier</p>
                        <p class="font-medium">{{ $subscription->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-body-sm text-on-surface-variant mb-1">Email</p>
                        <p class="font-medium">{{ $subscription->user->email }}</p>
                    </div>
                    <div>
                        <p class="text-body-sm text-on-surface-variant mb-1">Offre</p>
                        <p class="font-medium">{{ $subscription->plan_name }}</p>
                    </div>
                    <div>
                        <p class="text-body-sm text-on-surface-variant mb-1">Montant</p>
                        <p class="font-medium">{{ number_format($subscription->amount, 0, ',', ' ') }} {{ $subscription->currency }}</p>
                    </div>
                    <div>
                        <p class="text-body-sm text-on-surface-variant mb-1">Durée</p>
                        <p class="font-medium">{{ $subscription->duration_days }} jours</p>
                    </div>
                    <div>
                        <p class="text-body-sm text-on-surface-variant mb-1">Date début</p>
                        <p class="font-medium">{{ $subscription->starts_at?->format('d/m/Y H:i') ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-body-sm text-on-surface-variant mb-1">Date expiration</p>
                        <p class="font-medium">{{ $subscription->ends_at?->format('d/m/Y H:i') ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-body-sm text-on-surface-variant mb-1">Créé le</p>
                        <p class="font-medium">{{ $subscription->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>

                @if($subscription->status === 'active' && $subscription->ends_at)
                    <div class="mt-6 p-4 rounded-lg" style="background-color: #d1fae5;">
                        <p class="text-sm font-medium" style="color: #065f46;">
                            {{ $subscription->ends_at->diffInDays(now()) }} jour(s) restant(s) avant expiration.
                        </p>
                    </div>
                @endif
            </div>

            <div class="card">
                <div class="p-6 pb-0">
                    <h2 class="section-title">Historique des paiements</h2>
                </div>
                <div class="table-container mx-4 mb-4">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Montant</th>
                                <th>Statut</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($subscription->payments as $payment)
                                <tr>
                                    <td class="font-medium">#{{ $payment->id }}</td>
                                    <td>{{ number_format($payment->amount, 0, ',', ' ') }} {{ $payment->currency }}</td>
                                    <td>
                                        @php
                                            $payStatusClass = match($payment->status) {
                                                'approved' => 'badge-green',
                                                'failed' => 'badge-red',
                                                'pending' => 'badge-amber',
                                                default => 'badge-slate',
                                            };
                                        @endphp
                                        <span class="{{ $payStatusClass }}">{{ $payment->status }}</span>
                                    </td>
                                    <td class="text-on-surface-variant">{{ $payment->paid_at?->format('d/m/Y H:i') ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-on-surface-variant">Aucun paiement enregistré.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card p-6">
                <h3 class="text-sm font-semibold text-on-surface mb-4">Résumé</h3>
                <div class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-on-surface-variant">Total paiements</span>
                        <span class="font-medium">{{ $subscription->payments->count() }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-on-surface-variant">Montant cumulé</span>
                        <span class="font-medium">{{ number_format($subscription->payments->where('status', 'approved')->sum('amount'), 0, ',', ' ') }} {{ $subscription->currency }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
