@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Enregistrer un paiement</h1>
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-4 text-sm text-red-700">
            <ul class="list-disc pl-4">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif
    <form method="POST" action="{{ route('payments.store') }}" class="card p-6 space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Dépôt</label>
            <select name="deposit_id" id="deposit_select" class="w-full rounded-xl border-gray-300" required>
                <option value="">Choisir un dépôt</option>
                @foreach($deposits as $d)
                    <option value="{{ $d->id }}" data-cost="{{ $d->estimated_cost ?? 0 }}" {{ old('deposit_id') == $d->id ? 'selected' : '' }}>
                        {{ $d->depot_number }} — {{ $d->device->brand ?? '' }} {{ $d->device->model ?? '' }} ({{ $d->client->name ?? '—' }})
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Montant (FCFA)</label>
            <input type="number" name="amount" id="amount_input" value="{{ old('amount') }}" min="0" step="50" class="w-full rounded-xl border-gray-300" required>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Mode de paiement</label>
            <select name="method" class="w-full rounded-xl border-gray-300">
                <option value="">Sélectionner...</option>
                <option value="cash" {{ old('method') === 'cash' ? 'selected' : '' }}>Espèces</option>
                <option value="momo" {{ old('method') === 'momo' ? 'selected' : '' }}>MoMo</option>
                <option value="flooz" {{ old('method') === 'flooz' ? 'selected' : '' }}>Flooz</option>
                <option value="visa" {{ old('method') === 'visa' ? 'selected' : '' }}>Visa/Mastercard</option>
                <option value="virement" {{ old('method') === 'virement' ? 'selected' : '' }}>Virement</option>
                <option value="cheque" {{ old('method') === 'cheque' ? 'selected' : '' }}>Chèque</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Référence</label>
            <input type="text" name="reference" value="{{ old('reference') }}" class="w-full rounded-xl border-gray-300" placeholder="N° de transaction, reçu...">
        </div>
        <div class="flex gap-3">
            <button type="submit" class="btn-primary">Enregistrer le paiement</button>
            <a href="{{ route('payments.index') }}" class="btn-secondary">Annuler</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.getElementById('deposit_select').addEventListener('change', function() {
    const cost = this.options[this.selectedIndex]?.dataset?.cost;
    if (cost && cost > 0) {
        document.getElementById('amount_input').value = cost;
    }
});
</script>
@endpush
@endsection
