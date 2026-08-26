@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Nouveau bon de sortie</h1>
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-4 text-sm text-red-700">
            <ul class="list-disc pl-4">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif
    <form method="POST" action="{{ route('exit-slips.store') }}" class="card p-6 space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Dépôt</label>
            <select name="deposit_id" class="w-full rounded-xl border-gray-300" required>
                <option value="">Choisir un dépôt</option>
                @foreach($deposits as $d)
                    <option value="{{ $d->id }}" {{ old('deposit_id') == $d->id ? 'selected' : '' }}>
                        {{ $d->depot_number }} — {{ $d->device->brand ?? '' }} {{ $d->device->model ?? '' }} ({{ $d->client->name ?? '—' }})
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Notes</label>
            <textarea name="notes" class="w-full rounded-xl border-gray-300" rows="3" placeholder="Observations sur la restitution...">{{ old('notes') }}</textarea>
        </div>
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-sm text-amber-700">
            <strong>Attention :</strong> La création d'un bon de sortie marquera le dépôt comme "Restitué".
        </div>
        <div class="flex gap-3">
            <button type="submit" class="btn-primary">Créer le bon de sortie</button>
            <a href="{{ route('exit-slips.index') }}" class="btn-secondary">Annuler</a>
        </div>
    </form>
</div>
@endsection
