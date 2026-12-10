@extends('layouts.admin')
@section('title', 'Edit Client')
@section('subtitle', 'Update client information')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <a href="{{ route('admin.clients.index') }}" style="color:var(--text-muted);text-decoration:none">Clients</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span style="color:var(--accent)">Edit</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.clients.index') }}" class="btn-crm-edit">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
<div class="crm-card" style="max-width:700px">
    <form method="POST" action="{{ route('admin.clients.update', $client) }}">
        @csrf @method('PUT')

        <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:16px">
            Personal Information
        </h6>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="crm-label">Full Name</label>
                <input type="text" name="name" class="crm-form-control" value="{{ old('name', $client->user->name) }}" required>
            </div>
            <div class="col-md-6">
                <label class="crm-label">Email</label>
                <input type="email" name="email" class="crm-form-control" value="{{ old('email', $client->user->email) }}" required>
            </div>
            <div class="col-md-6">
                <label class="crm-label">Phone</label>
                <input type="text" name="phone" class="crm-form-control" value="{{ old('phone', $client->user->phone) }}">
            </div>
            <div class="col-md-6">
                <label class="crm-label">Company</label>
                <input type="text" name="company" class="crm-form-control" value="{{ old('company', $client->company) }}">
            </div>
            <div class="col-12">
                <label class="crm-label">Notes</label>
                <input type="text" name="notes" class="crm-form-control" value="{{ old('notes', $client->notes) }}">
            </div>
        </div>

        <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:16px;padding-top:16px;border-top:1px solid var(--border)">
            <i class="fas fa-map-marker-alt" style="color:var(--accent)"></i> Address
        </h6>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="crm-label">Country</label>
                <input type="text" name="pays" class="crm-form-control" value="{{ old('pays', $client->adresse->pays ?? 'Maroc') }}">
            </div>
            <div class="col-md-6">
                <label class="crm-label">City</label>
                <input type="text" name="ville" class="crm-form-control" value="{{ old('ville', $client->adresse->ville ?? '') }}">
            </div>
            <div class="col-md-6">
                <label class="crm-label">District (Quartier)</label>
                <input type="text" name="quartier" class="crm-form-control" value="{{ old('quartier', $client->adresse->quartier ?? '') }}">
            </div>
            <div class="col-md-6">
                <label class="crm-label">Postal Code</label>
                <input type="text" name="code_postal" class="crm-form-control" value="{{ old('code_postal', $client->adresse->code_postal ?? '') }}">
            </div>
            <div class="col-12">
                <label class="crm-label">Street (Rue)</label>
                <input type="text" name="rue" class="crm-form-control" value="{{ old('rue', $client->adresse->rue ?? '') }}">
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