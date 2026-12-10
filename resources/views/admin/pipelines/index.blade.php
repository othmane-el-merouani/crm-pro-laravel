@extends('layouts.admin')
@section('title', 'Sales Pipelines')
@section('subtitle', 'Manage your sales stages')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span>Pipelines</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.pipelines.create') }}" class="btn-crm-primary">
        <i class="fas fa-plus"></i> New Pipeline
    </a>
@endsection

@section('content')
<div class="row g-4">
    @forelse($pipelines as $pipeline)
    <div class="col-md-6">
        <div class="crm-card">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:16px">
                <div>
                    <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:16px">
                        {{ $pipeline->nom }}
                    </div>
                    <div style="font-size:12px;color:var(--text-muted);margin-top:4px">
                        {{ $pipeline->opportunites_count }} opportunités
                    </div>
                </div>
                <div style="display:flex;gap:6px">
                    <a href="{{ route('admin.pipelines.edit', $pipeline) }}" class="btn-crm-edit">
                        <i class="fas fa-pen"></i>
                    </a>
                    <form method="POST" action="{{ route('admin.pipelines.destroy', $pipeline) }}"
                          onsubmit="return confirm('Delete this pipeline?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-crm-danger">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Stages visualization --}}
            <div style="display:flex;gap:4px;flex-wrap:wrap">
                @foreach($pipeline->etapes as $i => $etape)
                <div style="display:flex;align-items:center;gap:4px">
                    <span style="background:rgba(108,99,255,{{ 0.1 + ($i * 0.1) }});color:var(--accent);padding:4px 10px;border-radius:20px;font-size:12px;white-space:nowrap">
                        {{ $etape }}
                    </span>
                    @if(!$loop->last)
                        <i class="fas fa-chevron-right" style="color:var(--text-muted);font-size:10px"></i>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="crm-card" style="text-align:center;padding:60px;color:var(--text-muted)">
            <i class="fas fa-project-diagram" style="font-size:32px;opacity:0.3;display:block;margin-bottom:12px"></i>
            No pipelines yet. <a href="{{ route('admin.pipelines.create') }}" style="color:var(--accent)">Create one!</a>
        </div>
    </div>
    @endforelse
</div>
@endsection