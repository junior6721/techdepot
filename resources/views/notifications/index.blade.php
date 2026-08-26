@extends('layouts.app')

@section('title', 'Mes notifications — TechDepot')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Notifications</h1>
            <p class="text-sm text-gray-500 mt-1">{{ $unreadCount }} non lue(s)</p>
        </div>
        @if($unreadCount > 0)
        <form method="POST" action="{{ route('notifications.readAll') }}">
            @csrf @method('PATCH')
            <button class="text-sm text-primary-600 hover:text-primary-700 font-medium">Tout marquer comme lu</button>
        </form>
        @endif
    </div>

    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium">{{ session('success') }}</div>
    @endif

    <div class="space-y-3">
        @forelse($notifications as $notification)
        <div class="card p-4 flex items-start gap-4 {{ !$notification->is_read ? 'border-l-4 border-primary-500' : '' }}">
            <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 {{ $notification->typeColor() }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $notification->typeIcon() }}"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2">
                    <h3 class="text-sm font-semibold text-gray-900">{{ $notification->title }}</h3>
                    @if(!$notification->is_read)
                    <span class="w-2 h-2 bg-primary-500 rounded-full"></span>
                    @endif
                </div>
                <p class="text-sm text-gray-600 mt-1">{{ $notification->message }}</p>
                <span class="text-[11px] text-gray-400 mt-2 block">{{ $notification->created_at->diffForHumans() }}</span>
            </div>
            @if(!$notification->is_read)
            <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                @csrf @method('PATCH')
                <button class="text-xs text-gray-400 hover:text-primary-600">✓</button>
            </form>
            @endif
        </div>
        @empty
        <div class="card p-12 text-center">
            <div class="w-12 h-12 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
            </div>
            <p class="text-sm text-gray-500">Aucune notification</p>
        </div>
        @endforelse
    </div>

    {{ $notifications->links() }}
</div>
@endsection
