@extends('layouts.app')
@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Paramètres</h1>
        <p class="text-sm text-gray-500">Configuration de votre atelier</p>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm">
        {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('settings.update') }}">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <div class="card p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Informations atelier</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nom de l'atelier</label>
                        <input type="text" name="workshop_name" value="{{ old('workshop_name', $settings['workshop_name'] ?? '') }}"
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                            placeholder="Nom de votre atelier">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" name="workshop_email" value="{{ old('workshop_email', $settings['workshop_email'] ?? '') }}"
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                            placeholder="contact@atelier.com">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Adresse</label>
                        <textarea name="workshop_address" rows="2"
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                            placeholder="Adresse complète de l'atelier">{{ old('workshop_address', $settings['workshop_address'] ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Téléphone</label>
                        <input type="text" name="workshop_phone" value="{{ old('workshop_phone', $settings['workshop_phone'] ?? '') }}"
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                            placeholder="+225 XX XX XX XX XX">
                    </div>
                </div>
            </div>

            <div class="card p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Préférences</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Devise</label>
                        <select name="currency" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            <option value="FCFA" {{ ($settings['currency'] ?? 'FCFA') === 'FCFA' ? 'selected' : '' }}>FCFA</option>
                            <option value="EUR" {{ ($settings['currency'] ?? '') === 'EUR' ? 'selected' : '' }}>EUR</option>
                            <option value="USD" {{ ($settings['currency'] ?? '') === 'USD' ? 'selected' : '' }}>USD</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Fuseau horaire</label>
                        <select name="timezone" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            <option value="Africa/Abidjan" {{ ($settings['timezone'] ?? '') === 'Africa/Abidjan' ? 'selected' : '' }}>Africa/Abidjan</option>
                            <option value="Africa/Dakar" {{ ($settings['timezone'] ?? '') === 'Africa/Dakar' ? 'selected' : '' }}>Africa/Dakar</option>
                            <option value="Africa/Abidjan" {{ ($settings['timezone'] ?? '') === 'Africa/Abidjan' ? 'selected' : '' }}>Africa/Lagos</option>
                        </select>
                    </div>
                    <div class="flex items-center gap-3">
                        <input type="checkbox" name="enable_notifications" id="enable_notifications" value="1"
                            {{ ($settings['enable_notifications'] ?? true) ? 'checked' : '' }}
                            class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <label for="enable_notifications" class="text-sm text-gray-700">Activer les notifications</label>
                    </div>
                    <div class="flex items-center gap-3">
                        <input type="checkbox" name="enable_sms" id="enable_sms" value="1"
                            {{ ($settings['enable_sms'] ?? false) ? 'checked' : '' }}
                            class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <label for="enable_sms" class="text-sm text-gray-700">Activer les SMS</label>
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="btn-primary">
                    Sauvegarder les paramètres
                </button>
            </div>
        </div>
    </form>
</div>
@endsection