@extends('layouts.admin')
@section('title', 'Détail utilisateur - Admin TechDepot')

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.users.index') }}" class="text-primary-600 hover:text-primary-800 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div>
            <h1 class="text-headline-xl">{{ $user->name }}</h1>
            <p class="text-on-surface-variant text-body-md mt-1">Détail de l'utilisateur #{{ $user->id }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="card p-6">
                <h2 class="section-title mb-5">Informations personnelles</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <p class="text-body-sm text-on-surface-variant mb-1">Nom</p>
                        <p class="font-medium">{{ $user->name }}</p>
                    </div>
                    <div>
                        <p class="text-body-sm text-on-surface-variant mb-1">Email</p>
                        <p class="font-medium">{{ $user->email }}</p>
                    </div>
                    <div>
                        <p class="text-body-sm text-on-surface-variant mb-1">Téléphone</p>
                        <p class="font-medium">{{ $user->phone ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-body-sm text-on-surface-variant mb-1">Rôle</p>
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
                    </div>
                    <div>
                        <p class="text-body-sm text-on-surface-variant mb-1">Statut</p>
                        @php
                            $isActive = isset($user->status) ? $user->status === 'active' : ($user->is_active ?? true);
                        @endphp
                        @if($isActive)
                            <span class="badge-green">Actif</span>
                        @else
                            <span class="badge-red">Inactif</span>
                        @endif
                    </div>
                    <div>
                        <p class="text-body-sm text-on-surface-variant mb-1">Dernière connexion</p>
                        <p class="font-medium">{{ $user->last_login_at?->diffForHumans() ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-body-sm text-on-surface-variant mb-1">Créé le</p>
                        <p class="font-medium">{{ $user->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-body-sm text-on-surface-variant mb-1">Dernière mise à jour</p>
                        <p class="font-medium">{{ $user->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="p-6 pb-0">
                    <h2 class="section-title">Dépôts</h2>
                </div>
                <div class="table-container mx-4 mb-4">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>N° Dépôt</th>
                                <th>Client</th>
                                <th>Appareil</th>
                                <th>Statut</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($deposits as $deposit)
                                <tr>
                                    <td class="font-medium">{{ $deposit->depot_number }}</td>
                                    <td>{{ $deposit->client->name ?? '—' }}</td>
                                    <td>{{ $deposit->device->brand ?? '—' }} {{ $deposit->device->model ?? '' }}</td>
                                    <td>
                                        @php
                                            $statusClass = match($deposit->status) {
                                                'en_attente' => 'badge-amber',
                                                'en_cours' => 'badge-blue',
                                                'repare' => 'badge-green',
                                                'restitue' => 'badge-green',
                                                'annule' => 'badge-red',
                                                default => 'badge-slate',
                                            };
                                        @endphp
                                        <span class="{{ $statusClass }}">{{ ucfirst(str_replace('_', ' ', $deposit->status)) }}</span>
                                    </td>
                                    <td class="text-on-surface-variant">{{ $deposit->created_at->format('d/m/Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-on-surface-variant">Aucun dépôt.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($deposits->hasPages())
                    <div class="px-5 py-3 border-t border-outline-variant">
                        {{ $deposits->links() }}
                    </div>
                @endif
            </div>

            <div class="card">
                <div class="p-6 pb-0">
                    <h2 class="section-title">Abonnements</h2>
                </div>
                <div class="table-container mx-4 mb-4">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Offre</th>
                                <th>Montant</th>
                                <th>Durée</th>
                                <th>Statut</th>
                                <th>Début</th>
                                <th>Fin</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($subscriptions as $sub)
                                <tr>
                                    <td class="font-medium">{{ $sub->plan_name }}</td>
                                    <td>{{ number_format($sub->amount, 0, ',', ' ') }} {{ $sub->currency }}</td>
                                    <td>{{ $sub->duration_days }} jours</td>
                                    <td>
                                        @php
                                            $subStatusClass = match($sub->status) {
                                                'active' => 'badge-green',
                                                'expired' => 'badge-red',
                                                'pending' => 'badge-amber',
                                                default => 'badge-slate',
                                            };
                                        @endphp
                                        <span class="{{ $subStatusClass }}">{{ ucfirst($sub->status) }}</span>
                                    </td>
                                    <td class="text-on-surface-variant">{{ $sub->starts_at?->format('d/m/Y') ?? '—' }}</td>
                                    <td class="text-on-surface-variant">{{ $sub->ends_at?->format('d/m/Y') ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-on-surface-variant">Aucun abonnement.</td>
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

        <div class="space-y-6">
            <div class="card p-6">
                <h3 class="text-sm font-semibold text-on-surface mb-4">Actions</h3>
                <div class="space-y-3">
                    <form method="POST" action="{{ route('admin.users.toggle-status', $user) }}">
                        @csrf
                        <button type="submit" class="w-full btn-secondary justify-center">
                            @if($isActive)
                                <svg class="w-4 h-4 mr-2 text-error" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                Désactiver le compte
                            @else
                                <svg class="w-4 h-4 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Activer le compte
                            @endif
                        </button>
                    </form>
                </div>
            </div>

            <div class="card p-6">
                <h3 class="text-sm font-semibold text-on-surface mb-4">Modifier le rôle</h3>
                <form method="POST" action="{{ route('admin.users.update-role', $user) }}">
                    @csrf
                    @method('PUT')
                    <select name="role" class="w-full rounded-lg border border-outline-variant px-3 py-2 text-sm mb-3 focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500">
                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Super Admin</option>
                        <option value="technicien" {{ $user->role === 'technicien' ? 'selected' : '' }}>Technicien</option>
                        <option value="client" {{ $user->role === 'client' ? 'selected' : '' }}>Client</option>
                    </select>
                    <button type="submit" class="w-full btn-primary justify-center">Enregistrer</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
