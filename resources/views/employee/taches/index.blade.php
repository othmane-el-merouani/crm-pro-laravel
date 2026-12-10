@extends('layouts.employee')
@section('title', 'My Tasks')
@section('subtitle', 'Manage your tasks')

@section('content')

<div style="margin-bottom: 24px; display: flex; gap: 10px;">
    <a href="{{ route('employee.taches.index', ['view' => 'list']) }}" 
       class="btn-crm-primary" 
       style="{{ $viewType !== 'calendar' ? '' : 'background:var(--bg-hover);color:var(--text-muted)' }}">
       <i class="fas fa-list"></i> List View
    </a>
    <a href="{{ route('employee.taches.index', ['view' => 'calendar']) }}" 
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
                <th>Priority</th>
                <th>Status</th>
                <th>Due Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($taches as $tache)
            <tr>
                <td style="font-weight:500">{{ $tache->titre }}</td>
                <td>
                    @php
                        $pColors = ['haute'=>'#ff6584','moyenne'=>'#ffc107','basse'=>'#43e97b'];
                        $pc = $pColors[$tache->priorite] ?? '#6b6b80';
                    @endphp
                    <span style="color:{{ $pc }};font-weight:600;font-size:12px">{{ ucfirst($tache->priorite ?? '—') }}</span>
                </td>
                <td><span class="badge-{{ $tache->statut === 'terminee' ? 'completed' : ($tache->statut === 'en_cours' ? 'pending' : 'inactive') }}">{{ ucfirst($tache->statut ?? '—') }}</span></td>
                <td style="color:var(--text-muted)">{{ $tache->date_echeance ? \Carbon\Carbon::parse($tache->date_echeance)->format('M d, Y') : '—' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align:center;color:var(--text-muted);padding:40px">
                    <i class="fas fa-tasks" style="font-size:32px;opacity:0.3;display:block;margin-bottom:12px"></i>
                    No tasks assigned yet.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($taches->hasPages())
    <div style="padding:16px;border-top:1px solid var(--border)">
        {{ $taches->links('pagination::simple-bootstrap-5') }}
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
        height: 600,
        events: [
            @foreach($allTaches as $t)
            {
                id: '{{ $t->id }}',
                title: '{{ addslashes($t->titre) }}',
                start: '{{ $t->date_echeance ? \Carbon\Carbon::parse($t->date_echeance)->format("Y-m-d") : "" }}',
                backgroundColor: '{{ strtolower($t->priorite) == "haute" || strtolower($t->priorite) == "urgente" ? "#ff6584" : (strtolower($t->priorite) == "moyenne" || strtolower($t->priorite) == "normale" ? "#ffc107" : "#43e97b") }}',
                borderColor: 'transparent'
            },
            @endforeach
        ]
    });
    calendar.render();
});
</script>
<style>
.fc-theme-standard td, .fc-theme-standard th { border-color: var(--border); }
.fc-theme-standard .fc-scrollgrid { border-color: var(--border); }
.fc-col-header-cell { background: var(--bg-hover); color: var(--text-muted); font-size: 13px; font-weight: 500; text-transform: uppercase; padding: 10px 0; }
.fc-daygrid-day-number { color: var(--text-primary); text-decoration: none; font-size: 14px; font-weight: 500; padding: 8px; }
.fc-day-today { background: rgba(56,249,215,0.05) !important; }
.fc .fc-button-primary { background-color: var(--bg-hover); border-color: var(--border); color: var(--text-primary); text-transform: capitalize; }
.fc .fc-button-primary:hover { background-color: var(--accent); border-color: var(--accent); color: #0a0a0f; }
.fc .fc-button-primary:not(:disabled).fc-button-active { background-color: var(--accent); border-color: var(--accent); color: #0a0a0f; }
.fc .fc-toolbar-title { font-family: 'Syne', sans-serif; font-weight: 700; color: var(--text-primary); }
</style>
@endif
@endpush