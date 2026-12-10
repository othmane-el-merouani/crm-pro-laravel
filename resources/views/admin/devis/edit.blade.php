@extends('layouts.admin')
@section('title', 'Edit Quote')
@section('subtitle', 'Update quote details')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <a href="{{ route('admin.devis.index') }}" style="color:var(--text-muted);text-decoration:none">Quotes</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span style="color:var(--accent)">Edit</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.devis.index') }}" class="btn-crm-edit">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
<div class="crm-card" style="max-width:560px">
    <form method="POST" action="{{ route('admin.devis.update', $devis) }}">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-12">
                <label class="crm-label">Quote Number</label>
                <input type="text" class="crm-form-control" value="{{ $devis->numero }}"
                       disabled style="opacity:0.6;cursor:not-allowed">
            </div>
            <div class="col-12">
                <label class="crm-label">Client</label>
                <select name="compte_client_id" class="crm-form-control" required>
                    @foreach($clients as $client)
                    <option value="{{ $client->id }}" {{ $devis->compte_client_id == $client->id ? 'selected' : '' }}>
                        {{ $client->user->name ?? 'N/A' }}
                        @if($client->company) — {{ $client->company }} @endif
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="crm-label">Date</label>
                <input type="date" name="date" class="crm-form-control"
                       value="{{ old('date', $devis->date->format('Y-m-d')) }}" required>
            </div>
            <div class="col-md-6">
                <label class="crm-label">Status</label>
                <select name="statut" class="crm-form-control">
                    @foreach(['brouillon','envoye','accepte','refuse','expire'] as $s)
                    <option value="{{ $s }}" {{ $devis->statut === $s ? 'selected' : '' }}>
                        {{ ucfirst($s) }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="crm-label">Total (MAD)</label>
                <input type="number" name="total" step="0.01" min="0"
                       class="crm-form-control" value="{{ old('total', $devis->total) }}" required>
            </div>
            <div class="col-12" style="margin-top:8px">
                <button type="submit" class="btn-crm-primary">
                    <i class="fas fa-save"></i> Save Changes
                </button>
            </div>
        </div>
    </form>
</div>
@endsection