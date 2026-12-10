@extends('layouts.admin')
@section('title', 'Quote Details')
@section('subtitle', 'View quote information')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <a href="{{ route('admin.devis.index') }}" style="color:var(--text-muted);text-decoration:none">Quotes</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span style="color:var(--accent)">{{ $devis->numero ?? '' }}</span>
@endsection

@section('topbar-actions')
    <div style="display:flex;gap:8px">
        <a href="{{ route('admin.devis.edit', $devis) }}" class="btn-crm-edit">
            <i class="fas fa-pen"></i> Edit
        </a>
        <a href="{{ route('admin.devis.index') }}" class="btn-crm-edit">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
@endsection

@section('content')
<div class="crm-card" style="max-width:600px">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
        <div>
            <div style="font-family:'Syne',sans-serif;font-size:24px;font-weight:800;color:var(--accent)">
                {{ $devis->numero }}
            </div>
            <div style="color:var(--text-muted);font-size:13px;margin-top:4px">
                Created {{ $devis->created_at->format('M d, Y') }}
            </div>
        </div>
        @php
            $colors = ['brouillon'=>['rgba(150,150,150,0.15)','#aaaaaa'],'envoye'=>['rgba(108,99,255,0.15)','#6c63ff'],'accepte'=>['rgba(67,233,123,0.15)','#43e97b'],'refuse'=>['rgba(255,101,132,0.15)','#ff6584'],'expire'=>['rgba(255,193,7,0.15)','#ffc107']];
            $c = $colors[$devis->statut] ?? $colors['brouillon'];
        @endphp
        <span style="background:{{ $c[0] }};color:{{ $c[1] }};padding:6px 14px;border-radius:20px;font-size:13px">
            {{ ucfirst($devis->statut) }}
        </span>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="crm-label">Client</div>
            <div style="font-weight:500">{{ $devis->client->user->name ?? '—' }}</div>
            @if($devis->client->company)
            <div style="color:var(--text-muted);font-size:12px">{{ $devis->client->company }}</div>
            @endif
        </div>
        <div class="col-md-6">
            <div class="crm-label">Quote Date</div>
            <div>{{ $devis->date->format('M d, Y') }}</div>
        </div>
        <div class="col-12" style="border-top:1px solid var(--border);padding-top:16px;margin-top:8px">
            <div class="crm-label">Total Amount</div>
            <div style="font-family:'Syne',sans-serif;font-size:28px;font-weight:800;color:var(--accent)">
                {{ number_format($devis->total, 2) }} MAD
            </div>
        </div>
    </div>
</div>
@endsection