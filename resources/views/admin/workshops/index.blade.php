@extends('layouts.admin')
@section('title', 'Ateliers - Admin TechDepot')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Gestion des ateliers</h1>
        <p class="text-sm text-gray-500">Consultez et gérez tous les ateliers enregistrés.</p>
    </div>

    {{-- Search --}}
    <form method="GET" action="{{ route('admin.workshops.index') }}">
        <div class="card p-4">
            <div class="flex items-center gap-3">
                <div class="flex-1">
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher par nom, email, téléphone, N° identification..." class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                    </div>
                </div>
                <button type="submit" class="btn-primary">Rechercher</button>
                @if(request('search') || request('status'))
                    <a href="{{ route('admin.workshops.index') }}" class="btn-secondary">Effacer</a>
                @endif
            </div>
        </div>
    </form>

    {{-- Filter Tabs --}}
    <div class="flex flex-wrap gap-2">
        @php
            $tabs = [
                '' => 'Tous',
                'active' => 'Actifs',
                'suspended' => 'Suspendus',
                'expired' => 'Expirés',
                'new' => 'Nouveaux',
            ];
            $currentStatus = request('status');
        @endphp
        @foreach($tabs as $value => $label)
            <a href="{{ route('admin.workshops.index', array_merge(request()->query(), ['status' => $value ?: null])) }}"
               class="px-4 py-2 rounded-lg text-sm font-medium transition-colors
                      {{ $currentStatus === $value || (!$currentStatus && $value === '') ? 'bg-primary-900 text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- Table --}}
    <div class="card overflow-hidden">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Atelier</th>
                        <th>Technicien</th>
                        <th>Téléphone</th>
                        <th>Email</th>
                        <th>Date inscription</th>
                        <th>Statut</th>
                        <th>Abonnement</th>
                        <th>Expiration</th>
                        <th>Clients</th>
                        <th>Dépôts</th>
                        <th>Dernière activité</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($workshops as $workshop)
                        <tr class="cursor-pointer" onclick="window.location='{{ route('admin.workshops.show', $workshop) }}'">
                            <td>
                                <div class="flex items-center gap-3">
                                    @if($workshop->avatar)
                                        <img src="{{ $workshop->avatar }}" alt="" class="w-8 h-8 rounded-full object-cover">
                                    @else
                                        <div class="w-8 h-8 rounded-full bg-primary-100 text-primary-800 flex items-center justify-center text-xs font-bold">
                                            {{ strtoupper(substr($workshop->name, 0, 2)) }}
                                        </div>
                                    @endif
                                    <span class="font-medium text-gray-900">{{ $workshop->name }}</span>
                                </div>
                            </td>
                            <td class="text-gray-700">{{ $workshop->name }}</td>
                            <td class="text-gray-500">{{ $workshop->phone ?? '—' }}</td>
                            <td class="text-gray-500">{{ $workshop->email }}</td>
                            <td class="text-gray-500">{{ $workshop->created_at->format('d/m/Y') }}</td>
                            <td>
                                @php
                                    $statusClass = match($workshop->status ?? 'active') {
                                        'active' => 'badge-green',
                                        'suspended' => 'badge-red',
                                        default => 'badge-slate',
                                    };
                                    $statusLabel = match($workshop->status ?? 'active') {
                                        'active' => 'Actif',
                                        'suspended' => 'Suspendu',
                                        default => 'Inconnu',
                                    };
                                @endphp
                                <span class="{{ $statusClass }}">{{ $statusLabel }}</span>
                            </td>
                            <td>
                                @if($workshop->activeSubscription)
                                    @php
                                        $sub = $workshop->activeSubscription;
                                        $daysLeft = $sub->ends_at ? now()->diffInDays($sub->ends_at, false) : 0;
                                        if ($sub->status === 'active' && $daysLeft > 14) {
                                            $subClass = 'badge-green';
                                            $subLabel = 'Actif';
                                        } elseif ($sub->status === 'active' && $daysLeft <= 14 && $daysLeft >= 0) {
                                            $subClass = 'badge-amber';
                                            $subLabel = 'Expire bientôt';
                                        } else {
                                            $subClass = 'badge-red';
                                            $subLabel = 'Expiré';
                                        }
                                    @endphp
                                    <span class="{{ $subClass }}">{{ $subLabel }}</span>
                                @else
                                    <span class="badge-slate">Aucun</span>
                                @endif
                            </td>
                            <td class="text-gray-500">
                                {{ $workshop->activeSubscription?->ends_at ? $workshop->activeSubscription->ends_at->format('d/m/Y') : '—' }}
                            </td>
                            <td class="text-gray-500 text-center">{{ $workshop->deposits_count ?? '—' }}</td>
                            <td class="text-gray-500 text-center">{{ $workshop->deposits_count ?? '—' }}</td>
                            <td class="text-gray-500">{{ $workshop->last_login_at ? $workshop->last_login_at->diffForHumans() : '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="px-4 py-12 text-center text-gray-400">
                                <p>Aucun atelier trouvé.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($workshops->hasPages())
            <div class="px-5 py-3 border-t border-gray-100">
                {{ $workshops->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
