@extends('layouts.admin')
@section('title', 'New Quote')
@section('subtitle', 'Create a client quote')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <a href="{{ route('admin.devis.index') }}" style="color:var(--text-muted);text-decoration:none">Quotes</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span style="color:var(--accent)">New Quote</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.devis.index') }}" class="btn-crm-edit">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
<div class="crm-card" style="max-width:560px">
    <form method="POST" action="{{ route('admin.devis.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-12">
                <label class="crm-label">Quote Number</label>
                <input type="text" class="crm-form-control"
                       value="{{ $numero }}" disabled
                       style="opacity:0.6;cursor:not-allowed">
                <div style="font-size:11px;color:var(--text-muted);margin-top:4px">Auto-generated</div>
            </div>
            <div class="col-12">
                <label class="crm-label">Client</label>
                <select name="compte_client_id" class="crm-form-control" required>
                    <option value="">Select client...</option>
                    @foreach($clients as $client)
                    <option value="{{ $client->id }}" {{ old('compte_client_id') == $client->id ? 'selected' : '' }}>
                        {{ $client->user->name ?? 'N/A' }}
                        @if($client->company) — {{ $client->company }} @endif
                    </option>
                    @endforeach
                </select>
                @error('compte_client_id')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="crm-label">Date</label>
                <input type="date" name="date" class="crm-form-control"
                       value="{{ old('date', date('Y-m-d')) }}" required>
                @error('date')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="crm-label">Status</label>
                <select name="statut" class="crm-form-control">
                    <option value="brouillon">Brouillon</option>
                    <option value="envoye">Envoyé</option>
                    <option value="accepte">Accepté</option>
                    <option value="refuse">Refusé</option>
                    <option value="expire">Expiré</option>
                </select>
            </div>
            <div class="col-12">
                <label class="crm-label">Total (MAD)</label>
                <input type="number" name="total" step="0.01" min="0"
                       class="crm-form-control"
                       value="{{ old('total', '0.00') }}" required>
                @error('total')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>
            <div class="col-12" style="margin-top:8px">
                <button type="submit" class="btn-crm-primary">
                    <i class="fas fa-plus"></i> Create Quote
                </button>
            </div>
        </div>
    </form>
</div>
@endsection