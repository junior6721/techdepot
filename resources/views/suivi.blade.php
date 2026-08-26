@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto text-center py-16">
    <div class="text-6xl mb-4">🔍</div>
    <h1 class="text-2xl font-bold text-gray-900">Suivi d'appareil</h1>
    <p class="mt-4 text-gray-600">Entrez votre numéro de dépôt pour suivre l'état de votre réparation.</p>
    <div class="mt-8">
        <form class="flex gap-3">
            <input type="text" placeholder="DEP-2026-000001" class="flex-1 rounded-xl border-gray-300">
            <button type="submit" class="btn-primary">Rechercher</button>
        </form>
    </div>
</div>
@endsection
