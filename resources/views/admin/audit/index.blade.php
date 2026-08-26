@extends('layouts.admin')
@section('title', 'Journal d\'audit - Admin TechDepot')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-headline-xl">Journal d'audit</h1>
        <p class="text-on-surface-variant text-body-md mt-1">Consultez l'ensemble des actions effectuées sur la plateforme.</p>
    </div>

    <form method="GET" action="{{ route('admin.audit.index') }}">
        <div class="card p-4">
            <div class="flex flex-wrap items-center gap-3">
                <input type="text" name="action" value="{{ request('action') }}" placeholder="Filtrer par action..."
                       class="flex-1 min-w-[200px] rounded-lg border border-outline-variant px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500">

                <select name="user_id" class="rounded-lg border border-outline-variant px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500">
                    <option value="">Tous les utilisateurs</option>
                </select>

                <select name="period" class="rounded-lg border border-outline-variant px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500">
                    <option value="">Toutes les périodes</option>
                    <option value="today" {{ request('period') === 'today' ? 'selected' : '' }}>Aujourd'hui</option>
                    <option value="week" {{ request('period') === 'week' ? 'selected' : '' }}>Cette semaine</option>
                    <option value="month" {{ request('period') === 'month' ? 'selected' : '' }}>Ce mois</option>
                    <option value="year" {{ request('period') === 'year' ? 'selected' : '' }}>Cette année</option>
                </select>

                <button type="submit" class="btn-primary">Filtrer</button>
                @if(request()->hasAny(['action', 'user_id', 'period']))
                    <a href="{{ route('admin.audit.index') }}" class="btn-secondary">Effacer</a>
                @endif
            </div>
        </div>
    </form>

    <div class="card overflow-hidden">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Qui</th>
                        <th>Action</th>
                        <th>Sur quoi</th>
                        <th>Quand</th>
                        <th>IP</th>
                        <th>Résultat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>
                                <div class="flex items-center gap-2">
                                    @if($log->user)
                                        <div class="w-6 h-6 rounded-full bg-primary-100 text-primary-800 flex items-center justify-center text-[10px] font-bold">
                                            {{ strtoupper(substr($log->user->name, 0, 2)) }}
                                        </div>
                                        <span class="font-medium">{{ $log->user->name }}</span>
                                    @else
                                        <span class="text-on-surface-variant">Système</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="badge-primary">{{ $log->action }}</span>
                            </td>
                            <td class="text-on-surface-variant">
                                @if($log->subject_type)
                                    {{ class_basename($log->subject_type) }} #{{ $log->subject_id }}
                                @else
                                    —
                                @endif
                            </td>
                            <td class="text-on-surface-variant text-sm">{{ $log->created_at->diffForHumans() }}</td>
                            <td class="text-on-surface-variant text-xs font-mono">{{ $log->ip_address ?? '—' }}</td>
                            <td>
                                @if(isset($log->properties['result']))
                                    @if($log->properties['result'] === 'success')
                                        <span class="badge-green">Succès</span>
                                    @else
                                        <span class="badge-red">Échec</span>
                                    @endif
                                @elseif(isset($log->properties['new_status']))
                                    <span class="badge-blue">{{ $log->properties['new_status'] }}</span>
                                @elseif(isset($log->properties['new_role']))
                                    <span class="badge-purple">{{ $log->properties['new_role'] }}</span>
                                @else
                                    <span class="badge-slate">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-on-surface-variant">
                                Aucune activité enregistrée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
            <div class="px-5 py-3 border-t border-outline-variant">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
