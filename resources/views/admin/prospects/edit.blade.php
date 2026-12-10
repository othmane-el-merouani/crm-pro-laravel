@extends('layouts.admin')
@section('title', 'Edit Prospect')
@section('subtitle', 'Update prospect information')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <a href="{{ route('admin.prospects.index') }}" style="color:var(--text-muted);text-decoration:none">Prospects</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span style="color:var(--accent)">Edit</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.prospects.index') }}" class="btn-crm-edit">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
<div class="crm-card" style="max-width:600px">
    <form method="POST" action="{{ route('admin.prospects.update', $prospect) }}">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="crm-label">Last Name (Nom) *</label>
                <input type="text" name="nom" class="crm-form-control" value="{{ old('nom', $prospect->nom) }}" required>
            </div>
            <div class="col-md-6">
                <label class="crm-label">First Name (Prénom)</label>
                <input type="text" name="prenom" class="crm-form-control" value="{{ old('prenom', $prospect->prenom) }}">
            </div>
            <div class="col-md-6">
                <label class="crm-label">Company</label>
                <input type="text" name="societe" class="crm-form-control" value="{{ old('societe', $prospect->societe) }}">
            </div>
            <div class="col-md-6">
                <label class="crm-label">Phone</label>
                <input type="text" name="telephone" class="crm-form-control" value="{{ old('telephone', $prospect->telephone) }}">
            </div>
            <div class="col-md-6">
                <label class="crm-label">Email</label>
                <input type="email" name="email" class="crm-form-control" value="{{ old('email', $prospect->email) }}">
            </div>
            <div class="col-md-6">
                <label class="crm-label">Source</label>
                <select name="source" class="crm-form-control">
                    <option value="">Select source...</option>
                    @foreach(['Website','Referral','Cold Call','Email Campaign','Social Media','Exhibition'] as $src)
                    <option value="{{ $src }}" {{ $prospect->source === $src ? 'selected' : '' }}>{{ $src }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="crm-label">Status</label>
                <select name="statut" class="crm-form-control">
                    @foreach(['nouveau','contacte','qualifie','converti','perdu'] as $s)
                    <option value="{{ $s }}" {{ $prospect->statut === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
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