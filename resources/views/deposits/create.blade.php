@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Nouveau dépôt</h1>
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-4 text-sm text-red-700">
            <ul class="list-disc pl-4">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif
    <form method="POST" action="{{ route('deposits.store') }}" class="card p-6 space-y-4" enctype="multipart/form-data">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Client</label>
            <select name="client_id" id="client_id" class="w-full rounded-xl border-gray-300" required>
                <option value="">Choisir un client</option>
                @foreach($clients as $c)
                    <option value="{{ $c->id }}" data-devices='@json($c->devices->map(fn($d) => ['id' => $d->id, 'label' => $d->brand . ' ' . $d->model . ' (' . $d->type . ')']))'>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Appareil</label>
            <select name="device_id" id="device_id" class="w-full rounded-xl border-gray-300" required>
                <option value="">Sélectionner d'abord un client</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Date de réception</label>
            <input type="date" name="date_reception" value="{{ date('Y-m-d') }}" class="w-full rounded-xl border-gray-300" required>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">État à la réception</label>
            <input type="text" name="etat_reception" value="{{ old('etat_reception') }}" class="w-full rounded-xl border-gray-300" placeholder="Ex: Écran intact, coque rayée">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Problème déclaré</label>
            <textarea name="probleme_declare" class="w-full rounded-xl border-gray-300" rows="3" required>{{ old('probleme_declare') }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Accessoires remis</label>
            <div class="flex flex-wrap gap-3 mt-1">
                @foreach(['Chargeur', 'Coque', 'Câble', 'Sac à dos', 'Écouteurs', 'Autre'] as $acc)
                    <label class="flex items-center gap-1.5 text-sm">
                        <input type="checkbox" name="accessoires[]" value="{{ $acc }}" {{ in_array($acc, old('accessoires', [])) ? 'checked' : '' }} class="rounded border-gray-300">
                        {{ $acc }}
                    </label>
                @endforeach
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Photos de l'appareil</label>
            <p class="text-xs text-gray-400 mb-2">Vous pouvez ajouter plusieurs photos (état de l'appareil à la réception)</p>
            <div id="photo-fields" class="space-y-2">
                <div class="flex gap-2 items-center photo-row">
                    <input type="file" name="photos[]" accept="image/*" class="flex-1 rounded-lg border-gray-300 text-sm">
                    <input type="text" name="photo_captions[]" placeholder="Légende (optionnel)" class="w-48 rounded-lg border-gray-300 text-sm">
                </div>
            </div>
            <button type="button" onclick="addPhotoField()" class="mt-2 text-sm text-blue-600 hover:text-blue-700">+ Ajouter une photo</button>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="btn-primary">Créer le dépôt</button>
            <a href="{{ route('deposits.index') }}" class="btn-secondary">Annuler</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.getElementById('client_id').addEventListener('change', function() {
    const option = this.options[this.selectedIndex];
    const deviceSelect = document.getElementById('device_id');
    deviceSelect.innerHTML = '<option value="">Choisir un appareil</option>';
    try {
        const devices = JSON.parse(option.dataset.devices || '[]');
        devices.forEach(d => {
            const opt = document.createElement('option');
            opt.value = d.id;
            opt.textContent = d.label;
            deviceSelect.appendChild(opt);
        });
    } catch(e) {}
});

function addPhotoField() {
    const container = document.getElementById('photo-fields');
    const row = document.createElement('div');
    row.className = 'flex gap-2 items-center photo-row';
    row.innerHTML = '<input type="file" name="photos[]" accept="image/*" class="flex-1 rounded-lg border-gray-300 text-sm"><input type="text" name="photo_captions[]" placeholder="Légende (optionnel)" class="w-48 rounded-lg border-gray-300 text-sm"><button type="button" onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700 text-sm">✕</button>';
    container.appendChild(row);
}
</script>
@endpush
@endsection
