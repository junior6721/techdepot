@extends('layouts.admin')
@section('title', 'Paiements d\'abonnement - Admin TechDepot')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-headline-xl">Paiements d'abonnement</h1>
        <p class="text-on-surface-variant text-body-md mt-1">Consultez l'ensemble des paiements d'abonnements.</p>
    </div>

    <form method="GET" action="{{ route('admin.subscription.payments') }}">
        <div class="card p-4">
            <div class="flex flex-wrap items-center gap-3">
                <select name="period" class="rounded-lg border border-outline-variant px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500">
                    <option value="">Toutes les périodes</option>
                    <option value="today" {{ request('period') === 'today' ? 'selected' : '' }}>Aujourd'hui</option>
                    <option value="week" {{ request('period') === 'week' ? 'selected' : '' }}>Cette semaine</option>
                    <option value="month" {{ request('period') === 'month' ? 'selected' : '' }}>Ce mois</option>
                    <option value="year" {{ request('period') === 'year' ? 'selected' : '' }}>Cette année</option>
                </select>

                <select name="status" class="rounded-lg border border-outline-variant px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500">
                    <option value="">Tous les statuts</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approuvé</option>
                    <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Échoué</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>En attente</option>
                </select>

                <input type="number" name="min_amount" value="{{ request('min_amount') }}" placeholder="Montant min"
                       class="w-28 rounded-lg border border-outline-variant px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500">
                <input type="number" name="max_amount" value="{{ request('max_amount') }}" placeholder="Montant max"
                       class="w-28 rounded-lg border border-outline-variant px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500">

                <button type="submit" class="btn-primary">Filtrer</button>
                @if(request()->hasAny(['period', 'status', 'min_amount', 'max_amount']))
                    <a href="{{ route('admin.subscription.payments') }}" class="btn-secondary">Effacer</a>
                @endif
            </div>
        </div>
    </form>

    <div class="card overflow-hidden">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Atelier</th>
                        <th>Offre</th>
                        <th>Montant</th>
                        <th>Devise</th>
                        <th>Statut</th>
                        <th>Référence</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td class="font-medium">#{{ $payment->id }}</td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-primary-100 text-primary-800 flex items-center justify-center text-[10px] font-bold">
                                        {{ strtoupper(substr($payment->user->name, 0, 2)) }}
                                    </div>
                                    <span>{{ $payment->user->name }}</span>
                                </div>
                            </td>
                            <td>{{ $payment->subscription->plan_name ?? '—' }}</td>
                            <td class="font-medium">{{ number_format($payment->amount, 0, ',', ' ') }}</td>
                            <td>{{ $payment->currency }}</td>
                            <td>
                                @php
                                    $statusClass = match($payment->status) {
                                        'approved' => 'badge-green',
                                        'failed' => 'badge-red',
                                        'pending' => 'badge-amber',
                                        default => 'badge-slate',
                                    };
                                @endphp
                                <span class="{{ $statusClass }}">{{ $payment->status }}</span>
                            </td>
                            <td class="text-on-surface-variant text-xs font-mono">{{ $payment->reference ?? $payment->transaction_id ?? '—' }}</td>
                            <td class="text-on-surface-variant">{{ $payment->paid_at?->format('d/m/Y H:i') ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center text-on-surface-variant">
                                Aucun paiement trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())
            <div class="px-5 py-3 border-t border-outline-variant">
                {{ $payments->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
