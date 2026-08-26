@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Modifier {{ $client->name }}</h1>
    <form method="POST" action="{{ route('clients.update', $client) }}" class="card p-6 space-y-4">
        @csrf @method('PUT')
        <div><label class="block text-sm font-medium mb-1">Nom</label><input type="text" name="name" value="{{ $client->name }}" class="w-full rounded-xl border-gray-300" required></div>
        <div><label class="block text-sm font-medium mb-1">Téléphone</label><input type="text" name="phone" value="{{ $client->phone }}" class="w-full rounded-xl border-gray-300" required></div>
        <div><label class="block text-sm font-medium mb-1">Email</label><input type="email" name="email" value="{{ $client->email }}" class="w-full rounded-xl border-gray-300"></div>
        <div class="flex gap-3">
            <button type="submit" class="btn-primary">Enregistrer</button>
            <a href="{{ route('clients.show', $client) }}" class="btn-secondary">Annuler</a>
        </div>
    </form>
</div>
@endsection
