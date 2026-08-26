@extends('layouts.app')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Factures</h1>
            <p class="text-sm text-gray-500">Gestion des paiements clients</p>
        </div>
        <a href="{{ route('invoices.create') }}" class="btn-primary">+ Nouvelle facture</a>
    </div>

    @php
        $totalPaid = $payments->where('status', 'paid')->sum('amount');
        $totalPending = $payments->where('status', 'pending')->sum('amount');
    @endphp

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="card p-4">
            <div class="text-xs text-gray-500 font-medium uppercase tracking-wider">Total facturé</div>
            <div class="mt-1 text-xl font-bold text-gray-900">{{ number_format($payments->sum('amount'), 0, ',', ' ') }} <span class="text-sm font-normal text-gray-500">FCFA</span></div>
        </div>
        <div class="card p-4">
            <div class="text-xs text-gray-500 font-medium uppercase tracking-wider">Payé</div>
            <div class="mt-1 text-xl font-bold text-emerald-600">{{ number_format($totalPaid, 0, ',', ' ') }} <span class="text-sm font-normal text-gray-500">FCFA</span></div>
        </div>
        <div class="card p-4">
            <div class="text-xs text-gray-500 font-medium uppercase tracking-wider">En attente</div>
            <div class="mt-1 text-xl font-bold text-amber-600">{{ number_format($totalPending, 0, ',', ' ') }} <span class="text-sm font-normal text-gray-500">FCFA</span></div>
        </div>
        <div class="card p-4">
            <div class="text-xs text-gray-500 font-medium uppercase tracking-wider">Nombre</div>
            <div class="mt-1 text-xl font-bold text-gray-900">{{ $payments->total() }}</div>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/50">
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Dépôt</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Client</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Montant</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Méthode</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Statut</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Date</th>
                        <th class="text-right px-5 py-3 font-semibold text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($payments as $payment)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-5 py-3">
                            <a href="{{ route('deposits.show', $payment->deposit) }}" class="font-mono text-xs font-semibold text-primary-600 hover:text-primary-700">
                                {{ $payment->deposit->depot_number ?? 'N/A' }}
                            </a>
                        </td>
                        <td class="px-5 py-3">
                            <div class="font-medium text-gray-900">{{ $payment->deposit->client->name ?? '—' }}</div>
                        </td>
                        <td class="px-5 py-3 text-gray-900 font-medium">{{ number_format($payment->amount, 0, ',', ' ') }} FCFA</td>
                        <td class="px-5 py-3">
                            @php
                                $methodColors = ['cash' => 'bg-emerald-100 text-emerald-700', 'momo' => 'bg-orange-100 text-orange-700', 'om' => 'bg-yellow-100 text-yellow-700', 'carte' => 'bg-blue-100 text-blue-700', 'virement' => 'bg-purple-100 text-purple-700'];
                            @endphp
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $methodColors[$payment->method] ?? 'bg-gray-100 text-gray-700' }}">{{ ucfirst($payment->method) }}</span>
                        </td>
                        <td class="px-5 py-3">
                            @php
                                $statusColors = ['paid' => 'bg-emerald-100 text-emerald-700', 'pending' => 'bg-amber-100 text-amber-700', 'failed' => 'bg-red-100 text-red-700'];
                                $statusLabels = ['paid' => 'Payé', 'pending' => 'En attente', 'failed' => 'Échoué'];
                            @endphp
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $statusColors[$payment->status] ?? 'bg-gray-100 text-gray-700' }}">{{ $statusLabels[$payment->status] ?? $payment->status }}</span>
                        </td>
                        <td class="px-5 py-3 text-gray-500">{{ $payment->paid_at ? $payment->paid_at->format('d/m/Y H:i') : $payment->created_at->format('d/m/Y') }}</td>
                        <td class="px-5 py-3 text-right">
                            <a href="{{ route('invoices.show', $payment) }}" class="text-gray-400 hover:text-primary-600 transition-colors" title="Voir">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-12 text-center text-gray-400">
                            <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/></svg>
                            <p class="text-sm">Aucune facture pour le moment.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())
        <div class="px-5 py-3 border-t border-gray-100">{{ $payments->links() }}</div>
        @endif
    </div>
</div>
@endsection
