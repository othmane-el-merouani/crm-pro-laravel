@extends('layouts.admin')
@section('title', 'Add Setting')
@section('subtitle', 'Create a new application parameter')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <a href="{{ route('admin.parametres.index') }}" style="color:var(--text-muted);text-decoration:none">Settings</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span style="color:var(--accent)">New Setting</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.parametres.index') }}" class="btn-crm-edit">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
<div class="crm-card" style="max-width:500px">
    <form method="POST" action="{{ route('admin.parametres.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="crm-label">Key (cle)</label>
                <input type="text" name="cle" class="crm-form-control"
                       placeholder="ex: company_name" value="{{ old('cle') }}" required>
                @error('cle')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="crm-label">Group (groupe)</label>
                <select name="groupe" class="crm-form-control">
                    <option value="general">General</option>
                    <option value="contact">Contact</option>
                    <option value="ventes">Ventes</option>
                    <option value="facturation">Facturation</option>
                </select>
            </div>
            <div class="col-12">
                <label class="crm-label">Value (valeur)</label>
                <input type="text" name="valeur" class="crm-form-control"
                       placeholder="Setting value" value="{{ old('valeur') }}">
            </div>
            <div class="col-12">
                <label class="crm-label">Description</label>
                <input type="text" name="description" class="crm-form-control"
                       placeholder="Human-readable description" value="{{ old('description') }}">
            </div>
            <div class="col-12" style="margin-top:8px">
                <button type="submit" class="btn-crm-primary">
                    <i class="fas fa-plus"></i> Add Setting
                </button>
            </div>
        </div>
    </form>
</div>
@endsection