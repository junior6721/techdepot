@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Modifier le dépôt {{ $deposit->depot_number }}</h1>
    <form method="POST" action="{{ route('deposits.update', $deposit) }}" class="card p-6 space-y-4">
        @csrf @method('PUT')
        <div><label class="block text-sm font-medium mb-1">Client</label>
            <select name="client_id" class="w-full rounded-xl border-gray-300">
                @foreach($clients as $c)<option value="{{ $c->id }}" {{ $deposit->client_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach
            </select></div>
        <div><label class="block text-sm font-medium mb-1">État à la réception</label>
            <input type="text" name="etat_reception" value="{{ $deposit->etat_reception }}" class="w-full rounded-xl border-gray-300"></div>
        <div><label class="block text-sm font-medium mb-1">Problème déclaré</label>
            <textarea name="probleme_declare" class="w-full rounded-xl border-gray-300" rows="3">{{ $deposit->probleme_declare }}</textarea></div>
        <div class="flex gap-3">
            <button type="submit" class="btn-primary">Enregistrer</button>
            <a href="{{ route('deposits.show', $deposit) }}" class="btn-secondary">Annuler</a>
        </div>
    </form>
</div>
@endsection
