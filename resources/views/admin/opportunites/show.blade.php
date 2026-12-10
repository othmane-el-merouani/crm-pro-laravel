@extends('layouts.admin')
@section('title', 'Opportunity Details')
@section('subtitle', 'View opportunity information')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <a href="{{ route('admin.opportunites.index') }}" style="color:var(--text-muted);text-decoration:none">Opportunities</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span style="color:var(--accent)">#{{ $opportunite->id }}</span>
@endsection

@section('topbar-actions')
    <div style="display:flex;gap:8px">
        <a href="{{ route('admin.opportunites.edit', $opportunite) }}" class="btn-crm-edit">
            <i class="fas fa-pen"></i> Edit
        </a>
        <a href="{{ route('admin.opportunites.index') }}" class="btn-crm-edit">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-md-8">
        <div class="crm-card">
            <div style="font-family:'Syne',sans-serif;font-size:20px;font-weight:800;margin-bottom:20px">
                {{ $opportunite->titre }}
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="crm-label">Prospect</div>
                    <div>{{ $opportunite->prospect->nom }} {{ $opportunite->prospect->prenom }}</div>
                    @if($opportunite->prospect->societe)
                    <div style="color:var(--text-muted);font-size:12px">{{ $opportunite->prospect->societe }}</div>
                    @endif
                </div>
                <div class="col-md-6">
                    <div class="crm-label">Owner</div>
                    <div>{{ $opportunite->owner->name ?? '—' }}</div>
                </div>
                <div class="col-md-6">
                    <div class="crm-label">Pipeline</div>
                    <div>{{ $opportunite->pipeline->nom ?? '—' }}</div>
                </div>
                <div class="col-md-6">
                    <div class="crm-label">Current Stage</div>
                    @if($opportunite->etape)
                    <span style="background:rgba(108,99,255,0.15);color:var(--accent);padding:4px 10px;border-radius:20px;font-size:12px">
                        {{ $opportunite->etape }}
                    </span>
                    @else <span style="color:var(--text-muted)">—</span>
                    @endif
                </div>
                <div class="col-md-6">
                    <div class="crm-label">Expected Close</div>
                    <div>{{ $opportunite->date_cloture_prevue ? $opportunite->date_cloture_prevue->format('M d, Y') : '—' }}</div>
                </div>
                <div class="col-md-6">
                    <div class="crm-label">Created</div>
                    <div>{{ $opportunite->created_at->format('M d, Y') }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="crm-card" style="text-align:center">
            <div class="crm-label">Estimated Value</div>
            <div style="font-family:'Syne',sans-serif;font-size:28px;font-weight:800;color:var(--accent);margin:8px 0">
                {{ number_format($opportunite->valeur_estimee, 2) }}
                <span style="font-size:16px">MAD</span>
            </div>
            <div class="crm-label" style="margin-top:16px">Probability</div>
            <div style="font-size:36px;font-weight:800;margin:8px 0">{{ $opportunite->probabilite }}%</div>
            <div style="height:8px;background:var(--bg-hover);border-radius:4px;margin-top:8px">
                <div style="width:{{ $opportunite->probabilite }}%;height:100%;background:linear-gradient(90deg,var(--accent),var(--accent2));border-radius:4px"></div>
            </div>
        </div>
    </div>
</div>
@endsection