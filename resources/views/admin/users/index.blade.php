@extends('layouts.admin')
@section('title', 'Gestion des utilisateurs - Admin TechDepot')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-headline-xl">Gestion des utilisateurs</h1>
        <p class="text-on-surface-variant text-body-md mt-1">Consultez et gérez tous les utilisateurs de la plateforme.</p>
    </div>

    <form method="GET" action="{{ route('admin.users.index') }}">
        <div class="card p-4">
            <div class="flex items-center gap-3">
                <div class="flex-1">
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-on-surface-variant" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher par nom, email..."
                               class="w-full pl-10 pr-4 py-2 rounded-lg border border-outline-variant text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500">
                    </div>
                </div>
                <button type="submit" class="btn-primary">Rechercher</button>
                @if(request('search') || request('role'))
                    <a href="{{ route('admin.users.index') }}" class="btn-secondary">Effacer</a>
                @endif
            </div>
        </div>
    </form>

    <div class="flex flex-wrap gap-2">
        @php
            $tabs = [
                '' => 'Tous',
                'admin' => 'Super Admin',
                'technicien' => 'Technicien',
            ];
            $currentRole = request('role');
        @endphp
        @foreach($tabs as $value => $label)
            <a href="{{ route('admin.users.index', array_merge(request()->query(), ['role' => $value ?: null])) }}"
               class="px-4 py-2 rounded-lg text-sm font-medium transition-colors
                      {{ $currentRole === $value || (!$currentRole && $value === '') ? 'bg-primary-900 text-white' : 'bg-white text-on-surface-variant border border-outline-variant hover:bg-surface-container-low' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="card overflow-hidden">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Rôle</th>
                        <th>Atelier</th>
                        <th>Statut</th>
                        <th>Dernière connexion</th>
                        <th>Date création</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-full bg-primary-100 text-primary-800 flex items-center justify-center text-xs font-bold">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </div>
                                    <a href="{{ route('admin.users.show', $user) }}" class="font-medium text-primary-600 hover:text-primary-800">
                                        {{ $user->name }}
                                    </a>
                                </div>
                            </td>
                            <td class="text-on-surface-variant">{{ $user->email }}</td>
                            <td class="text-on-surface-variant">{{ $user->phone ?? '—' }}</td>
                            <td>
                                @php
                                    $roleClass = match($user->role) {
                                        'admin' => 'badge-purple',
                                        'technicien' => 'badge-blue',
                                        default => 'badge-slate',
                                    };
                                    $roleLabel = match($user->role) {
                                        'admin' => 'Super Admin',
                                        'technicien' => 'Technicien',
                                        default => ucfirst($user->role),
                                    };
                                @endphp
                                <span class="{{ $roleClass }}">{{ $roleLabel }}</span>
                            </td>
                            <td class="text-on-surface-variant">{{ $user->workshop_name ?? '—' }}</td>
                            <td>
                                @php
                                    $isActive = isset($user->status) ? $user->status === 'active' : ($user->is_active ?? true);
                                @endphp
                                @if($isActive)
                                    <span class="badge-green">Actif</span>
                                @else
                                    <span class="badge-red">Inactif</span>
                                @endif
                            </td>
                            <td class="text-on-surface-variant text-sm">{{ $user->last_login_at?->diffForHumans() ?? '—' }}</td>
                            <td class="text-on-surface-variant text-sm">{{ $user->created_at->format('d/m/Y') }}</td>
                            <td>
                                <div class="flex items-center gap-1">
                                    <a href="{{ route('admin.users.show', $user) }}" class="btn-secondary text-xs px-2.5 py-1.5" title="Voir détails">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.users.toggle-status', $user) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="btn-secondary text-xs px-2.5 py-1.5" title="Changer le statut">
                                            @if($isActive)
                                                <svg class="w-3.5 h-3.5 text-error" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                            @else
                                                <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            @endif
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-12 text-center text-on-surface-variant">
                                Aucun utilisateur trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="px-5 py-3 border-t border-outline-variant">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
