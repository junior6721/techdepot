@extends(Auth::user()->role === 'admin' ? 'layouts.admin' : 'layouts.app')
@section('content')
@php
    $u = auth()->user();
    $isAdmin = $u->role === 'admin';
@endphp

<div class="max-w-4xl mx-auto space-y-6">

    {{-- En-tête profil --}}
    <div class="{{ $isAdmin ? 'admin-card' : 'card' }} overflow-hidden">
        <div class="h-32 relative {{ $isAdmin ? 'bg-gradient-to-r from-amber-600 via-amber-500 to-orange-500' : 'bg-gradient-to-r from-primary-700 via-primary-600 to-primary-500' }}">
        </div>
        <div class="px-8 pb-8 -mt-12 relative">
            <div class="flex items-end gap-5 mb-6">
                <div class="w-24 h-24 rounded-2xl text-2xl border-4 shadow-xl flex items-center justify-center flex-shrink-0
                    {{ $isAdmin ? 'admin-avatar border-gray-900' : 'bg-primary-600 text-white border-white' }}">
                    {{ substr($u->name, 0, 2) }}
                </div>
                <div class="pb-1">
                    <h1 class="text-xl font-bold {{ $isAdmin ? 'text-white' : 'text-gray-900' }}">{{ $u->name }}</h1>
                    <p class="text-sm {{ $isAdmin ? 'text-gray-400' : 'text-gray-500' }}">{{ $u->email }}</p>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="{{ $isAdmin ? 'bg-white/5 border-white/5' : 'bg-gray-50 border-gray-100' }} rounded-xl p-3 border">
                    <div class="text-[10px] {{ $isAdmin ? 'text-gray-500' : 'text-gray-400' }} uppercase tracking-wider font-semibold mb-1">Rôle</div>
                    <div class="text-sm font-semibold {{ $isAdmin ? 'text-amber-400' : 'text-primary-600' }}">{{ $isAdmin ? 'Super Admin' : ucfirst($u->role) }}</div>
                </div>
                <div class="{{ $isAdmin ? 'bg-white/5 border-white/5' : 'bg-gray-50 border-gray-100' }} rounded-xl p-3 border">
                    <div class="text-[10px] {{ $isAdmin ? 'text-gray-500' : 'text-gray-400' }} uppercase tracking-wider font-semibold mb-1">Inscrit le</div>
                    <div class="text-sm font-semibold {{ $isAdmin ? 'text-gray-300' : 'text-gray-700' }}">{{ $u->created_at->format('d/m/Y') }}</div>
                </div>
                <div class="{{ $isAdmin ? 'bg-white/5 border-white/5' : 'bg-gray-50 border-gray-100' }} rounded-xl p-3 border">
                    <div class="text-[10px] {{ $isAdmin ? 'text-gray-500' : 'text-gray-400' }} uppercase tracking-wider font-semibold mb-1">Dernière activité</div>
                    <div class="text-sm font-semibold {{ $isAdmin ? 'text-gray-300' : 'text-gray-700' }}">{{ $u->updated_at->diffForHumans() }}</div>
                </div>
                <div class="{{ $isAdmin ? 'bg-white/5 border-white/5' : 'bg-gray-50 border-gray-100' }} rounded-xl p-3 border">
                    <div class="text-[10px] {{ $isAdmin ? 'text-gray-500' : 'text-gray-400' }} uppercase tracking-wider font-semibold mb-1">Statut</div>
                    <div class="flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full {{ $u->is_active ? 'bg-emerald-400 shadow-lg shadow-emerald-400/40' : 'bg-red-400' }}"></span>
                        <span class="text-sm font-semibold {{ $isAdmin ? 'text-gray-300' : 'text-gray-700' }}">{{ $u->is_active ? 'Actif' : 'Inactif' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Sidebar infos --}}
        <div class="space-y-6">
            <div class="{{ $isAdmin ? 'admin-card' : 'card' }} p-6">
                <h3 class="text-sm font-semibold {{ $isAdmin ? 'text-white' : 'text-gray-900' }} mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4 {{ $isAdmin ? 'text-amber-400' : 'text-primary-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Informations
                </h3>
                <div class="space-y-3">
                    <div class="flex items-center gap-3 text-sm">
                        <svg class="w-4 h-4 {{ $isAdmin ? 'text-gray-500' : 'text-gray-400' }} flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span class="{{ $isAdmin ? 'text-gray-400' : 'text-gray-500' }}">Nom :</span>
                        <span class="{{ $isAdmin ? 'text-gray-200' : 'text-gray-700' }} font-medium">{{ $u->name }}</span>
                    </div>
                    <div class="flex items-center gap-3 text-sm">
                        <svg class="w-4 h-4 {{ $isAdmin ? 'text-gray-500' : 'text-gray-400' }} flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span class="{{ $isAdmin ? 'text-gray-400' : 'text-gray-500' }}">Email :</span>
                        <span class="{{ $isAdmin ? 'text-gray-200' : 'text-gray-700' }} font-medium">{{ $u->email }}</span>
                    </div>
                    <div class="flex items-center gap-3 text-sm">
                        <svg class="w-4 h-4 {{ $isAdmin ? 'text-gray-500' : 'text-gray-400' }} flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        <span class="{{ $isAdmin ? 'text-gray-400' : 'text-gray-500' }}">Rôle :</span>
                        <span class="{{ $isAdmin ? 'text-amber-400' : 'text-primary-600' }} font-semibold">{{ $isAdmin ? 'Super Admin' : ucfirst($u->role) }}</span>
                    </div>
                </div>
            </div>

            <div class="{{ $isAdmin ? 'admin-card' : 'card' }} p-6">
                <h3 class="text-sm font-semibold {{ $isAdmin ? 'text-white' : 'text-gray-900' }} mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4 {{ $isAdmin ? 'text-emerald-400' : 'text-emerald-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    Sécurité
                </h3>
                <div class="space-y-3">
                    <div class="flex items-center gap-3 text-sm">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 flex-shrink-0"></span>
                        <span class="{{ $isAdmin ? 'text-gray-300' : 'text-gray-600' }}">Mot de passe configuré</span>
                    </div>
                    <div class="flex items-center gap-3 text-sm">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 flex-shrink-0"></span>
                        <span class="{{ $isAdmin ? 'text-gray-300' : 'text-gray-600' }}">Session sécurisée</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Formulaire principal --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Modifier le profil --}}
            <div class="{{ $isAdmin ? 'admin-card' : 'card' }} p-6">
                <h3 class="text-sm font-semibold {{ $isAdmin ? 'text-white' : 'text-gray-900' }} mb-6 flex items-center gap-2">
                    <svg class="w-4 h-4 {{ $isAdmin ? 'text-amber-400' : 'text-primary-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Modifier mes informations
                </h3>
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="space-y-4">
                        <div>
                            <label for="name" class="block text-xs font-semibold {{ $isAdmin ? 'text-gray-400' : 'text-gray-500' }} uppercase tracking-wider mb-2">Nom complet</label>
                            <input id="name" type="text" name="name" value="{{ old('name', $u->name) }}" required
                                class="{{ $isAdmin ? 'admin-input' : 'w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent text-gray-900' }}"
                                placeholder="Votre nom">
                            @error('name')
                                <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="email" class="block text-xs font-semibold {{ $isAdmin ? 'text-gray-400' : 'text-gray-500' }} uppercase tracking-wider mb-2">Adresse email</label>
                            <input id="email" type="email" name="email" value="{{ old('email', $u->email) }}" required
                                class="{{ $isAdmin ? 'admin-input' : 'w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent text-gray-900' }}"
                                placeholder="votre@email.com">
                            @error('email')
                                <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end">
                        <button type="submit" class="{{ $isAdmin ? 'admin-btn' : 'btn-primary' }}">Enregistrer les modifications</button>
                    </div>
                </form>
            </div>

            {{-- Mot de passe --}}
            <div class="{{ $isAdmin ? 'admin-card' : 'card' }} p-6">
                <h3 class="text-sm font-semibold {{ $isAdmin ? 'text-white' : 'text-gray-900' }} mb-6 flex items-center gap-2">
                    <svg class="w-4 h-4 {{ $isAdmin ? 'text-amber-400' : 'text-primary-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                    Changer le mot de passe
                </h3>
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="space-y-4">
                        <div>
                            <label for="current_password" class="block text-xs font-semibold {{ $isAdmin ? 'text-gray-400' : 'text-gray-500' }} uppercase tracking-wider mb-2">Mot de passe actuel</label>
                            <input id="current_password" type="password" name="current_password" required autocomplete="current-password"
                                class="{{ $isAdmin ? 'admin-input' : 'w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent text-gray-900' }}"
                                placeholder="••••••••">
                            @error('current_password')
                                <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="password" class="block text-xs font-semibold {{ $isAdmin ? 'text-gray-400' : 'text-gray-500' }} uppercase tracking-wider mb-2">Nouveau mot de passe</label>
                                <input id="password" type="password" name="password" required autocomplete="new-password"
                                    class="{{ $isAdmin ? 'admin-input' : 'w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent text-gray-900' }}"
                                    placeholder="••••••••">
                                @error('password')
                                    <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="password_confirmation" class="block text-xs font-semibold {{ $isAdmin ? 'text-gray-400' : 'text-gray-500' }} uppercase tracking-wider mb-2">Confirmer</label>
                                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                                    class="{{ $isAdmin ? 'admin-input' : 'w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent text-gray-900' }}"
                                    placeholder="••••••••">
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end">
                        <button type="submit" class="{{ $isAdmin ? 'admin-btn' : 'btn-primary' }}">Mettre à jour le mot de passe</button>
                    </div>
                </form>
            </div>

            {{-- Zone dangereuse --}}
            <div class="{{ $isAdmin ? 'admin-card' : 'card' }} p-6 {{ $isAdmin ? 'border border-red-500/20' : 'border border-red-200' }}">
                <h3 class="text-sm font-semibold {{ $isAdmin ? 'text-red-400' : 'text-red-600' }} mb-2 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                    Zone dangereuse
                </h3>
                <p class="text-sm {{ $isAdmin ? 'text-gray-400' : 'text-gray-500' }} mb-4">Supprimer votre compte de manière permanente. Cette action est irréversible.</p>

                <form method="POST" action="{{ route('profile.destroy') }}" x-data="{ confirm: false }">
                    @csrf
                    @method('DELETE')

                    <div x-show="!confirm" x-transition>
                        <button type="button" @click="confirm = true"
                            class="inline-flex items-center gap-2 px-4 py-2.5 {{ $isAdmin ? 'bg-red-500/10 text-red-400 border-red-500/20 hover:bg-red-500/20' : 'bg-red-50 text-red-600 border-red-200 hover:bg-red-100' }} text-sm font-semibold rounded-xl border transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            Supprimer mon compte
                        </button>
                    </div>

                    <div x-show="confirm" x-transition class="space-y-4">
                        <div class="{{ $isAdmin ? 'bg-red-500/10 border-red-500/20' : 'bg-red-50 border-red-200' }} rounded-xl p-4 border">
                            <p class="text-sm {{ $isAdmin ? 'text-red-400' : 'text-red-600' }} font-medium mb-2">Tapez «&nbsp;SUPPRIMER&nbsp;» pour confirmer :</p>
                            <div class="flex items-center gap-3">
                                <input type="text" name="password" placeholder="SUPPRIMER" required
                                    class="flex-1 {{ $isAdmin ? 'admin-input' : 'w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-red-500 focus:border-transparent text-gray-900' }}">
                                <button type="submit" class="px-4 py-2.5 bg-red-600 text-white text-sm font-semibold rounded-xl hover:bg-red-700 transition-colors">
                                    Confirmer
                                </button>
                                <button type="button" @click="confirm = false" class="{{ $isAdmin ? 'admin-btn-secondary' : 'btn-secondary' }}">
                                    Annuler
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
