@extends('layouts.admin')
@section('title', 'Prospect Details')
@section('subtitle', 'View prospect information')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <a href="{{ route('admin.prospects.index') }}" style="color:var(--text-muted);text-decoration:none">Prospects</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span style="color:var(--accent)">{{ $prospect->prenom }} {{ $prospect->nom }}</span>
@endsection

@section('topbar-actions')
    <div style="display:flex;gap:8px">
        <a href="{{ route('admin.prospects.edit', $prospect) }}" class="btn-crm-edit">
            <i class="fas fa-pen"></i> Edit
        </a>
        <a href="{{ route('admin.prospects.index') }}" class="btn-crm-edit">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="crm-card" style="text-align:center">
            <div style="width:70px;height:70px;background:linear-gradient(135deg,var(--accent),var(--accent2));border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:800;color:#0a0a0f;margin:0 auto 16px">
                {{ strtoupper(substr($prospect->nom, 0, 1)) }}
            </div>
            <div style="font-family:'Syne',sans-serif;font-size:18px;font-weight:700">{{ $prospect->nom_complet }}</div>
            @if($prospect->societe)
            <div style="color:var(--text-muted);font-size:13px;margin-top:4px">{{ $prospect->societe }}</div>
            @endif
            <div style="margin-top:12px">
                @php
                    $colors = ['nouveau'=>['rgba(56,249,215,0.15)','#38f9d7'],'contacte'=>['rgba(108,99,255,0.15)','#6c63ff'],'qualifie'=>['rgba(255,193,7,0.15)','#ffc107'],'converti'=>['rgba(67,233,123,0.15)','#43e97b'],'perdu'=>['rgba(255,101,132,0.15)','#ff6584']];
                    $c = $colors[$prospect->statut] ?? $colors['nouveau'];
                @endphp
                <span style="background:{{ $c[0] }};color:{{ $c[1] }};padding:4px 12px;border-radius:20px;font-size:12px">
                    {{ ucfirst($prospect->statut) }}
                </span>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="crm-card">
            <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:20px">Contact Details</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="crm-label">Email</div>
                    <div>{{ $prospect->email ?? '—' }}</div>
                </div>
                <div class="col-md-6">
                    <div class="crm-label">Phone</div>
                    <div>{{ $prospect->telephone ?? '—' }}</div>
                </div>
                <div class="col-md-6">
                    <div class="crm-label">Source</div>
                    <div>{{ $prospect->source ?? '—' }}</div>
                </div>
                <div class="col-md-6">
                    <div class="crm-label">Created</div>
                    <div>{{ $prospect->created_at->format('M d, Y') }}</div>
                </div>
                <div class="col-md-6">
                    <div class="crm-label">Opportunities</div>
                    <div>{{ $prospect->opportunites->count() }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection