@extends('layouts.admin')

@section('title', 'Notifications — Admin')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Notifications</h1>
            <p class="text-sm text-gray-500 mt-1">Envoyer des notifications aux utilisateurs</p>
        </div>
        <a href="{{ route('admin.notifications.create') }}" class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nouvelle notification
        </a>
    </div>

    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium">{{ session('success') }}</div>
    @endif

    {{-- Filtres --}}
    <div class="flex gap-3">
        <a href="{{ route('admin.notifications.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ !request('status') ? 'bg-amber-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">Toutes</a>
        <a href="{{ route('admin.notifications.index', ['status' => 'unread']) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ request('status') === 'unread' ? 'bg-amber-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">Non lues</a>
        <a href="{{ route('admin.notifications.index', ['status' => 'read']) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ request('status') === 'read' ? 'bg-amber-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">Lues</a>
    </div>

    {{-- Liste --}}
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        @forelse($notifications as $notification)
        <div class="px-6 py-4 border-b border-gray-100 last:border-0 flex items-start gap-4">
            <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 {{ $notification->typeColor() }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $notification->typeIcon() }}"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2">
                    <h3 class="text-sm font-semibold text-gray-900">{{ $notification->title }}</h3>
                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold
                        {{ match($notification->type) { 'warning' => 'bg-amber-100 text-amber-700', 'success' => 'bg-emerald-100 text-emerald-700', 'urgent' => 'bg-red-100 text-red-700', default => 'bg-blue-100 text-blue-700' } }}">{{ ucfirst($notification->type) }}</span>
                    @if($notification->is_broadcast)
                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-purple-100 text-purple-700">Tous</span>
                    @else
                    <span class="text-[10px] text-gray-400">→ {{ $notification->user->name ?? 'N/A' }}</span>
                    @endif
                    @if(!$notification->is_read)
                    <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                    @endif
                </div>
                <p class="text-sm text-gray-600 mt-1">{{ $notification->message }}</p>
                <div class="flex items-center gap-3 mt-2 text-[11px] text-gray-400">
                    <span>De: {{ $notification->sender->name ?? 'Système' }}</span>
                    <span>•</span>
                    <span>{{ $notification->created_at->diffForHumans() }}</span>
                </div>
            </div>
            <div class="flex gap-2">
                @if(!$notification->is_read)
                <form method="POST" action="{{ route('admin.notifications.read', $notification) }}">
                    @csrf @method('PATCH')
                    <button class="text-xs text-gray-400 hover:text-emerald-600 transition-colors" title="Marquer lu">✓</button>
                </form>
                @endif
                <form method="POST" action="{{ route('admin.notifications.destroy', $notification) }}" onsubmit="return confirm('Supprimer ?')">
                    @csrf @method('DELETE')
                    <button class="text-xs text-gray-400 hover:text-red-600 transition-colors" title="Supprimer">✕</button>
                </form>
            </div>
        </div>
        @empty
        <div class="px-6 py-12 text-center text-sm text-gray-400">Aucune notification</div>
        @endforelse
    </div>

    {{ $notifications->links() }}
</div>
@endsection
