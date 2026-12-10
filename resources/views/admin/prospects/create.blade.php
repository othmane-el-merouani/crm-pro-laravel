@extends('layouts.admin')
@section('title', 'Add Prospect')
@section('subtitle', 'Add a new potential client')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <a href="{{ route('admin.prospects.index') }}" style="color:var(--text-muted);text-decoration:none">Prospects</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span style="color:var(--accent)">New Prospect</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.prospects.index') }}" class="btn-crm-edit">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
<div class="crm-card" style="max-width:600px">
    <form method="POST" action="{{ route('admin.prospects.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="crm-label">Last Name (Nom) *</label>
                <input type="text" name="nom" class="crm-form-control" value="{{ old('nom') }}" required>
                @error('nom')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="crm-label">First Name (Prénom)</label>
                <input type="text" name="prenom" class="crm-form-control" value="{{ old('prenom') }}">
            </div>
            <div class="col-md-6">
                <label class="crm-label">Company</label>
                <input type="text" name="societe" class="crm-form-control" value="{{ old('societe') }}">
            </div>
            <div class="col-md-6">
                <label class="crm-label">Phone</label>
                <input type="text" name="telephone" class="crm-form-control" value="{{ old('telephone') }}">
            </div>
            <div class="col-md-6">
                <label class="crm-label">Email</label>
                <input type="email" name="email" class="crm-form-control" value="{{ old('email') }}">
            </div>
            <div class="col-md-6">
                <label class="crm-label">Source</label>
                <select name="source" class="crm-form-control">
                    <option value="">Select source...</option>
                    <option value="Website">Website</option>
                    <option value="Referral">Referral</option>
                    <option value="Cold Call">Cold Call</option>
                    <option value="Email Campaign">Email Campaign</option>
                    <option value="Social Media">Social Media</option>
                    <option value="Exhibition">Exhibition</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="crm-label">Status</label>
                <select name="statut" class="crm-form-control">
                    <option value="nouveau">Nouveau</option>
                    <option value="contacte">Contacté</option>
                    <option value="qualifie">Qualifié</option>
                    <option value="converti">Converti</option>
                    <option value="perdu">Perdu</option>
                </select>
            </div>
            <div class="col-12" style="margin-top:8px">
                <button type="submit" class="btn-crm-primary">
                    <i class="fas fa-plus"></i> Add Prospect
                </button>
            </div>
        </div>
    </form>
</div>
@endsection