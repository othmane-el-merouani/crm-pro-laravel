@extends('layouts.admin')
@section('title', 'Opportunities Kanban')
@section('subtitle', 'Drag and drop opportunities across stages')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span>Opportunities</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.opportunites.create') }}" class="btn-crm-primary">
        <i class="fas fa-plus"></i> New Opportunity
    </a>
@endsection

@push('styles')
<style>
.kanban-wrapper {
    display: flex;
    gap: 20px;
    overflow-x: auto;
    padding-bottom: 16px;
    min-height: calc(100vh - 250px);
    align-items: flex-start;
}
.kanban-column {
    background: var(--bg-hover);
    border: 1px solid var(--border);
    border-radius: 12px;
    width: 320px;
    min-width: 320px;
    display: flex;
    flex-direction: column;
}
.kanban-header {
    padding: 16px;
    border-bottom: 2px solid var(--bg-card);
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-weight: 600;
}
.kanban-badge {
    background: rgba(108,99,255,0.15);
    color: var(--accent);
    padding: 2px 8px;
    border-radius: 20px;
    font-size: 11px;
}
.kanban-body {
    padding: 12px;
    flex: 1;
    min-height: 150px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.kanban-card {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 16px;
    cursor: grab;
    transition: transform 0.2s, border-color 0.2s;
}
.kanban-card:hover {
    border-color: var(--accent);
    transform: translateY(-2px);
}
.kanban-card:active {
    cursor: grabbing;
}
.kanban-card-title {
    font-weight: 600;
    margin-bottom: 8px;
    font-size: 14px;
    color: var(--text-primary);
}
.kanban-card-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 12px;
    color: var(--text-muted);
    margin-bottom: 12px;
}
.kanban-card-val {
    font-weight: 600;
    color: var(--accent);
}
.kanban-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 1px solid var(--border);
    padding-top: 12px;
}
.kanban-ghost {
    opacity: 0.4;
    background: rgba(108,99,255,0.05);
    border: 1px dashed var(--accent);
}
</style>
@endpush

@section('content')

@if($pipelines->isEmpty())
<div class="crm-card" style="text-align:center;padding:40px">
    <i class="fas fa-project-diagram" style="font-size:32px;opacity:0.3;margin-bottom:12px;display:block"></i>
    <div style="color:var(--text-muted);margin-bottom:16px">No pipelines available. You must create a pipeline first to use the Kanban view.</div>
    <a href="{{ route('admin.pipelines.create') }}" class="btn-crm-primary">Create Pipeline</a>
</div>
@else

<div style="margin-bottom: 24px; display: flex; align-items: center; gap: 16px;">
    <label style="font-size:13px; color:var(--text-muted); font-weight:500">Active Pipeline:</label>
    <form id="pipeline-form" method="GET" action="{{ route('admin.opportunites.index') }}" style="display:inline-block">
        <select name="pipeline_id" onchange="document.getElementById('pipeline-form').submit()" 
                style="background:var(--bg-card); border:1px solid var(--border); color:var(--text-primary); padding:8px 16px; border-radius:8px; font-size:14px; outline:none; cursor:pointer">
            @foreach($pipelines as $p)
                <option value="{{ $p->id }}" {{ $currentPipeline && $currentPipeline->id === $p->id ? 'selected' : '' }}>
                    {{ $p->nom }}
                </option>
            @endforeach
        </select>
    </form>
</div>

@if($currentPipeline)
    <div class="kanban-wrapper">
        @foreach($currentPipeline->etapes as $etape)
            @php
                $stageOpps = $opportunites->where('etape', $etape);
                $stageValue = $stageOpps->sum('valeur_estimee');
            @endphp
            <div class="kanban-column">
                <div class="kanban-header">
                    <div>{{ $etape }} <span class="kanban-badge" style="margin-left:8px">{{ $stageOpps->count() }}</span></div>
                    <div style="font-size:12px;color:var(--text-muted);font-weight:400">{{ number_format($stageValue, 0) }} MAD</div>
                </div>
                <div class="kanban-body sortable-list" data-stage="{{ $etape }}">
                    @foreach($stageOpps as $opp)
                        <div class="kanban-card" data-id="{{ $opp->id }}">
                            <div class="kanban-card-title">{{ $opp->titre }}</div>
                            <div class="kanban-card-meta">
                                <div>{{ $opp->prospect->nom }} {{ $opp->prospect->prenom }}</div>
                                <div class="kanban-card-val">{{ number_format($opp->valeur_estimee, 0) }}</div>
                            </div>
                            
                            <!-- Probability Bar -->
                            <div style="display:flex;align-items:center;gap:8px;margin-bottom:12px">
                                <div style="flex:1;height:4px;background:var(--bg-card);border-radius:2px;overflow:hidden">
                                    <div style="width:{{ $opp->probabilite }}%;height:100%;background:linear-gradient(90deg,var(--accent),var(--accent2))"></div>
                                </div>
                                <span style="font-size:10px;font-weight:600;color:var(--text-muted)">{{ $opp->probabilite }}%</span>
                            </div>

                            <div class="kanban-card-footer">
                                <div style="font-size:11px;color:var(--text-muted)">
                                    <i class="fas fa-user-circle me-1"></i> {{ $opp->owner->name ?? 'Unassigned' }}
                                </div>
                                <div style="display:flex;gap:6px">
                                    <a href="{{ route('admin.opportunites.show', $opp) }}" style="color:var(--text-muted);text-decoration:none"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('admin.opportunites.edit', $opp) }}" style="color:var(--accent);text-decoration:none"><i class="fas fa-pen"></i></a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="crm-card" style="text-align:center;padding:40px;color:var(--text-muted)">
        Select a valid pipeline to view the Kanban board.
    </div>
@endif

@endif

@endsection

@push('scripts')
@if($currentPipeline)
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const lists = document.querySelectorAll('.sortable-list');
    lists.forEach(list => {
        new Sortable(list, {
            group: 'kanban',
            animation: 150,
            ghostClass: 'kanban-ghost',
            onEnd: function (evt) {
                const itemEl = evt.item;
                const newStage = evt.to.getAttribute('data-stage');
                const oppId = itemEl.getAttribute('data-id');
                
                // If it actually moved to a different stage
                if(evt.from !== evt.to) {
                    // Make AJAX call to update stage
                    fetch(`/admin/opportunites/${oppId}/stage`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ etape: newStage })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if(data.success) {
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'success',
                                title: 'Stage updated!',
                                showConfirmButton: false,
                                timer: 2000,
                                background: '#13131a',
                                color: '#f0f0f5',
                                iconColor: '#43e97b'
                            });
                            // Optionally reload page to update column totals
                            // setTimeout(() => location.reload(), 1000);
                        } else {
                            throw new Error('Update failed');
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'error',
                            title: 'Failed to update stage',
                            showConfirmButton: false,
                            timer: 3000,
                            background: '#13131a',
                            color: '#f0f0f5',
                            iconColor: '#ff6584'
                        });
                        // Revert the drag vertically (not strictly necessary but good UX)
                        evt.from.appendChild(itemEl);
                    });
                }
            }
        });
    });
});
</script>
@endif
@endpush