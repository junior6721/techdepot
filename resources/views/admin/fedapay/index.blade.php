@extends('layouts.admin')
@section('title', 'FedaPay — Événements Webhook - Admin TechDepot')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-headline-xl">FedaPay — Événements Webhook</h1>
        <p class="text-on-surface-variant text-body-md mt-1">Consultez les événements webhook reçus de FedaPay.</p>
    </div>

    <form method="GET" action="{{ route('admin.fedapay.index') }}">
        <div class="card p-4">
            <div class="flex flex-wrap items-center gap-3">
                <select name="status" class="rounded-lg border border-outline-variant px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500">
                    <option value="">Tous les statuts</option>
                    <option value="success" {{ request('status') === 'success' ? 'selected' : '' }}>Traité</option>
                    <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Échec</option>
                    <option value="received" {{ request('status') === 'received' ? 'selected' : '' }}>Reçu</option>
                </select>

                <select name="period" class="rounded-lg border border-outline-variant px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500">
                    <option value="">Toutes les périodes</option>
                    <option value="today" {{ request('period') === 'today' ? 'selected' : '' }}>Aujourd'hui</option>
                    <option value="week" {{ request('period') === 'week' ? 'selected' : '' }}>Cette semaine</option>
                    <option value="month" {{ request('period') === 'month' ? 'selected' : '' }}>Ce mois</option>
                </select>

                <button type="submit" class="btn-primary">Filtrer</button>
                @if(request()->hasAny(['status', 'period']))
                    <a href="{{ route('admin.fedapay.index') }}" class="btn-secondary">Effacer</a>
                @endif
            </div>
        </div>
    </form>

    <div class="space-y-3">
        @forelse($events as $event)
            @php
                $eventStatus = $event->properties['status'] ?? 'received';
                $borderColor = match($eventStatus) {
                    'success', 'approved' => '#10b981',
                    'failed' => '#ef4444',
                    default => '#3b82f6',
                };
                $statusClass = match($eventStatus) {
                    'success', 'approved' => 'badge-green',
                    'failed' => 'badge-red',
                    default => 'badge-blue',
                };
                $statusLabel = match($eventStatus) {
                    'success', 'approved' => 'Traité',
                    'failed' => 'Échec',
                    default => 'Reçu',
                };
            @endphp
            <div class="card overflow-hidden" x-data="{ open: false }" style="border-left: 4px solid {{ $borderColor }};">
                <div class="p-4 cursor-pointer hover:bg-surface-container-low transition-colors" @click="open = !open">
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3 flex-1 min-w-0">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="font-medium text-sm text-on-surface">{{ $event->action }}</span>
                                    <span class="{{ $statusClass }}">{{ $statusLabel }}</span>
                                </div>
                                <div class="text-xs text-on-surface-variant mt-0.5">
                                    @if($event->user)
                                        <span>{{ $event->user->name }}</span> ·
                                    @endif
                                    <span class="font-mono">Transaction #{{ $event->properties['transaction_id'] ?? '—' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 flex-shrink-0">
                            <div class="text-right">
                                <p class="text-xs text-on-surface-variant">Réception</p>
                                <p class="text-xs font-medium">{{ $event->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                            @if(isset($event->properties['processed_at']))
                                <div class="text-right">
                                    <p class="text-xs text-on-surface-variant">Traitement</p>
                                    <p class="text-xs font-medium">{{ \Carbon\Carbon::parse($event->properties['processed_at'])->format('d/m/Y H:i') }}</p>
                                </div>
                            @endif
                            @if(isset($event->properties['error']))
                                <span class="badge-red text-xs">Erreur</span>
                            @endif
                            <svg class="w-4 h-4 text-on-surface-variant transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </div>
                </div>

                <div x-show="open" x-collapse x-cloak class="border-t border-outline-variant">
                    <div class="p-4 bg-surface-container-lowest">
                        <p class="text-xs font-semibold text-on-surface-variant mb-2">Détail technique</p>
                        <pre class="text-xs font-mono text-on-surface bg-surface-container-low p-4 rounded-lg overflow-x-auto max-h-64">{{ json_encode($event->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                    </div>
                </div>
            </div>
        @empty
            <div class="card p-12 text-center">
                <svg class="w-12 h-12 mx-auto text-on-surface-variant/40 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                <p class="text-on-surface-variant">Aucun événement webhook enregistré.</p>
            </div>
        @endforelse
    </div>

    @if($events->hasPages())
        <div class="card px-5 py-3">
            {{ $events->links() }}
        </div>
    @endif
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/collapse.min.js" defer></script>
@endpush
@endsection
