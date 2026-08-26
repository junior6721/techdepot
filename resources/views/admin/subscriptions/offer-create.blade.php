@extends('layouts.admin')
@section('title', 'Créer une offre - Admin TechDepot')

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.subscriptions.offers') }}" class="text-primary-600 hover:text-primary-800 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div>
            <h1 class="text-headline-xl">Créer une offre</h1>
            <p class="text-on-surface-variant text-body-md mt-1">Ajoutez une nouvelle offre d'abonnement.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.subscriptions.offer.store') }}">
        @csrf
        <div class="card p-6 max-w-2xl">
            <div class="space-y-5">
                <div>
                    <label for="plan_name" class="block text-sm font-medium text-on-surface mb-1.5">Nom offre</label>
                    <input type="text" id="plan_name" name="plan_name" value="{{ old('plan_name') }}" required
                           class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500"
                           placeholder="Ex: Premium Mensuel">
                    @error('plan_name')
                        <p class="text-sm text-error mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="amount" class="block text-sm font-medium text-on-surface mb-1.5">Prix (FCFA)</label>
                        <input type="number" id="amount" name="amount" value="{{ old('amount') }}" required min="0"
                               class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500"
                               placeholder="Ex: 15000">
                        @error('amount')
                            <p class="text-sm text-error mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="currency" class="block text-sm font-medium text-on-surface mb-1.5">Devise</label>
                        <select id="currency" name="currency" required
                                class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500">
                            <option value="FCFA" {{ old('currency', 'FCFA') === 'FCFA' ? 'selected' : '' }}>FCFA</option>
                            <option value="XOF" {{ old('currency') === 'XOF' ? 'selected' : '' }}>XOF</option>
                            <option value="XAF" {{ old('currency') === 'XAF' ? 'selected' : '' }}>XAF</option>
                        </select>
                        @error('currency')
                            <p class="text-sm text-error mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="duration_days" class="block text-sm font-medium text-on-surface mb-1.5">Durée (jours)</label>
                    <input type="number" id="duration_days" name="duration_days" value="{{ old('duration_days') }}" required min="1"
                           class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500"
                           placeholder="Ex: 30">
                    @error('duration_days')
                        <p class="text-sm text-error mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-on-surface mb-1.5">Description (optionnel)</label>
                    <textarea id="description" name="description" rows="3"
                              class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500"
                              placeholder="Décrivez l'offre...">{{ old('description') }}</textarea>
                </div>
            </div>

            <div class="mt-6 flex items-center gap-3">
                <button type="submit" class="btn-primary">Créer l'offre</button>
                <a href="{{ route('admin.subscriptions.offers') }}" class="btn-secondary">Annuler</a>
            </div>
        </div>
    </form>
</div>
@endsection
