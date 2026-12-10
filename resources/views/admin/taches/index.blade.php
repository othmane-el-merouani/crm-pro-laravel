@extends('layouts.admin')
@section('title', 'CRM Tasks')
@section('subtitle', 'Manage team tasks')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span>Tasks</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.taches.create') }}" class="btn-crm-primary">
        <i class="fas fa-plus"></i> New Task
    </a>
@endsection

@section('content')

<div style="margin-bottom: 24px; display: flex; gap: 10px;">
    <a href="{{ route('admin.taches.index', ['view' => 'list']) }}" 
       class="btn-crm-primary" 
       style="{{ $viewType !== 'calendar' ? '' : 'background:var(--bg-hover);color:var(--text-muted)' }}">
       <i class="fas fa-list"></i> List View
    </a>
    <a href="{{ route('admin.taches.index', ['view' => 'calendar']) }}" 
       class="btn-crm-primary" 
       style="{{ $viewType === 'calendar' ? '' : 'background:var(--bg-hover);color:var(--text-muted)' }}">
       <i class="fas fa-calendar-alt"></i> Calendar View
    </a>
</div>

@if($viewType === 'calendar')
    <div class="crm-card">
        <div id="calendar"></div>
    </div>
@else
<div class="crm-card">
    <table class="crm-table">
        <thead>
            <tr>
                <th>Task</th>
                <th>Assigned To</th>
                <th>Linked To</th>
                <th>Due Date</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($taches as $tache)
            <tr>
                <td>
                    <div style="font-weight:500">{{ $tache->titre }}</div>
                    @if($tache->description)
                    <div style="font-size:11px;color:var(--text-muted);margin-top:2px">
                        {{ Str::limit($tache->description, 50) }}
                    </div>
                    @endif
                </td>
                <td>{{ $tache->owner->name ?? '—' }}</td>
                <td>
                    @if($tache->objet_type)
                    <span style="background:rgba(108,99,255,0.1);color:var(--accent);padding:2px 8px;border-radius:20px;font-size:11px">
                        {{ $tache->objet_label }} #{{ $tache->objet_id }}
                    </span>
                    @else
                    <span style="color:var(--text-muted)">—</span>
                    @endif
                </td>
                <td style="font-size:13px;color:var(--text-muted)">
                    {{ $tache->date_echeance ? $tache->date_echeance->format('M d, Y') : '—' }}
                </td>
                <td>
                    @php
                        $pColors = [
                            'basse'   => ['rgba(150,150,150,0.15)', '#aaaaaa'],
                            'normale' => ['rgba(108,99,255,0.15)',  '#6c63ff'],
                            'haute'   => ['rgba(255,193,7,0.15)',   '#ffc107'],
                            'urgente' => ['rgba(255,101,132,0.15)', '#ff6584'],
                        ];
                        $pc = $pColors[$tache->priorite] ?? $pColors['normale'];
                    @endphp
                    <span style="background:{{ $pc[0] }};color:{{ $pc[1] }};padding:3px 8px;border-radius:20px;font-size:11px">
                        {{ ucfirst($tache->priorite) }}
                    </span>
                </td>
                <td>
                    @php
                        $sColors = [
                            'a_faire'  => ['rgba(108,99,255,0.15)',  '#6c63ff'],
                            'en_cours' => ['rgba(255,193,7,0.15)',   '#ffc107'],
                            'terminee' => ['rgba(67,233,123,0.15)',  '#43e97b'],
                            'annulee'  => ['rgba(255,101,132,0.15)', '#ff6584'],
                        ];
                        $sc = $sColors[$tache->statut] ?? $sColors['a_faire'];
                    @endphp
                    <span style="background:{{ $sc[0] }};color:{{ $sc[1] }};padding:3px 8px;border-radius:20px;font-size:11px">
                        {{ ucfirst(str_replace('_', ' ', $tache->statut)) }}
                    </span>
                </td>
                <td>
                    <div style="display:flex;gap:6px">
                        <a href="{{ route('admin.taches.edit', $tache) }}" class="btn-crm-edit">
                            <i class="fas fa-pen"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.taches.destroy', $tache) }}"
                              onsubmit="return confirm('Delete this task?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-crm-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;color:var(--text-muted);padding:40px">
                    <i class="fas fa-tasks" style="font-size:32px;opacity:0.3;display:block;margin-bottom:12px"></i>
                    No tasks yet. <a href="{{ route('admin.taches.create') }}" style="color:var(--accent)">Create one!</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($taches->hasPages())
    <div style="padding:16px;border-top:1px solid var(--border)">
        {{ $taches->links('pagination::simple-bootstrap-5') }}
    </div>
    @endif

</div>
@endif
@endsection

@push('scripts')
@if($viewType === 'calendar')
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        height: 650,
        events: [
            @foreach($allTaches as $t)
            {
                id: '{{ $t->id }}',
                title: '{{ addslashes($t->titre) }}',
                start: '{{ $t->date_echeance ? $t->date_echeance->format('Y-m-d') : '' }}',
                url: '{{ route("admin.taches.edit", $t) }}',
                backgroundColor: '{{ $t->priorite == "urgente" ? "#ff6584" : ($t->priorite == "haute" ? "#ffc107" : "#6c63ff") }}',
                borderColor: 'transparent'
            },
            @endforeach
        ],
        eventClick: function(info) {
            info.jsEvent.preventDefault();
            if (info.event.url) {
                window.location.href = info.event.url;
            }
        }
    });
    calendar.render();
});
</script>
<style>
.fc-theme-standard td, .fc-theme-standard th { border-color: var(--border); }
.fc-theme-standard .fc-scrollgrid { border-color: var(--border); }
.fc-col-header-cell { background: var(--bg-hover); color: var(--text-muted); font-size: 13px; font-weight: 500; text-transform: uppercase; padding: 10px 0; }
.fc-daygrid-day-number { color: var(--text-primary); text-decoration: none; font-size: 14px; font-weight: 500; padding: 8px; }
.fc-day-today { background: rgba(108,99,255,0.05) !important; }
.fc .fc-button-primary { background-color: var(--bg-hover); border-color: var(--border); color: var(--text-primary); text-transform: capitalize; }
.fc .fc-button-primary:hover { background-color: var(--accent); border-color: var(--accent); color: white; }
.fc .fc-button-primary:not(:disabled).fc-button-active { background-color: var(--accent); border-color: var(--accent); }
.fc .fc-toolbar-title { font-family: 'Syne', sans-serif; font-weight: 700; color: var(--text-primary); }
</style>
@endif
@endpush