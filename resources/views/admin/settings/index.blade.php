@extends('layouts.admin')
@section('title', 'Paramètres - Admin TechDepot')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-headline-xl">Paramètres de la plateforme</h1>
        <p class="text-on-surface-variant text-body-md mt-1">Configurez les paramètres globaux de TechDepot.</p>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-lg" style="background-color: #d1fae5; border: 1px solid #a7f3d0;">
            <p class="text-sm font-medium" style="color: #065f46;">{{ session('success') }}</p>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <div class="card p-6">
                <h2 class="section-title mb-5">Général</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="platform_name" class="block text-sm font-medium text-on-surface mb-1.5">Nom plateforme</label>
                        <input type="text" id="platform_name" name="platform_name" value="{{ old('platform_name', $settings['platform_name'] ?? '') }}" required
                               class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500">
                        @error('platform_name')
                            <p class="text-sm text-error mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="platform_email" class="block text-sm font-medium text-on-surface mb-1.5">Email contact</label>
                        <input type="email" id="platform_email" name="platform_email" value="{{ old('platform_email', $settings['platform_email'] ?? '') }}" required
                               class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500">
                        @error('platform_email')
                            <p class="text-sm text-error mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="platform_phone" class="block text-sm font-medium text-on-surface mb-1.5">Téléphone</label>
                        <input type="text" id="platform_phone" name="platform_phone" value="{{ old('platform_phone', $settings['platform_phone'] ?? '') }}"
                               class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500">
                        @error('platform_phone')
                            <p class="text-sm text-error mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="currency" class="block text-sm font-medium text-on-surface mb-1.5">Devise</label>
                        <select id="currency" name="currency" required
                                class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500">
                            <option value="FCFA" {{ ($settings['currency'] ?? '') === 'FCFA' ? 'selected' : '' }}>FCFA</option>
                            <option value="XOF" {{ ($settings['currency'] ?? '') === 'XOF' ? 'selected' : '' }}>XOF</option>
                            <option value="XAF" {{ ($settings['currency'] ?? '') === 'XAF' ? 'selected' : '' }}>XAF</option>
                        </select>
                        @error('currency')
                            <p class="text-sm text-error mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="platform_address" class="block text-sm font-medium text-on-surface mb-1.5">Adresse</label>
                        <input type="text" id="platform_address" name="platform_address" value="{{ old('platform_address', $settings['platform_address'] ?? '') }}"
                               class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500">
                        @error('platform_address')
                            <p class="text-sm text-error mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="card p-6">
                <h2 class="section-title mb-5">Abonnements</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="subscription_reminder_days" class="block text-sm font-medium text-on-surface mb-1.5">Rappel expiration (jours avant)</label>
                        <input type="number" id="subscription_reminder_days" name="subscription_reminder_days"
                               value="{{ old('subscription_reminder_days', $settings['subscription_reminder_days'] ?? 30) }}"
                               min="1" max="90" required
                               class="w-full rounded-lg border border-outline-variant px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500">
                        @error('subscription_reminder_days')
                            <p class="text-sm text-error mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="card p-6">
                <h2 class="section-title mb-5">FedaPay</h2>
                <div class="p-4 rounded-lg" style="background-color: #d6e0f1;">
                    <p class="text-sm" style="color: #1a2744;">
                        Les clés API FedaPay sont configurées dans le fichier <code class="font-mono text-xs bg-white px-1.5 py-0.5 rounded">.env</code> et ne peuvent pas être modifiées depuis cette interface pour des raisons de sécurité.
                    </p>
                </div>
                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-on-surface mb-1.5">Environnement</label>
                        <p class="text-sm text-on-surface-variant">{{ config('app.env') === 'production' ? 'Production' : 'Sandbox' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-on-surface mb-1.5">Clé publique</label>
                        <p class="text-sm text-on-surface-variant font-mono">{{ Str::mask(config('fedapay.public_key', ''), '*', 8) }}</p>
                    </div>
                </div>
            </div>

            <div class="card p-6">
                <h2 class="section-title mb-5">Emails</h2>
                <div class="p-4 rounded-lg" style="background-color: #eceef0;">
                    <p class="text-sm text-on-surface-variant">
                        Les templates d'emails sont gérés via les fichiers Blade dans <code class="font-mono text-xs bg-white px-1.5 py-0.5 rounded">resources/views/emails/</code>.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="btn-primary">Enregistrer les paramètres</button>
            </div>
        </div>
    </form>
</div>
@endsection
