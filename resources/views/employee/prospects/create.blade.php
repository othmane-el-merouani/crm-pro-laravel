@extends('layouts.employee')
@section('title', 'Add Prospect')
@section('subtitle', 'Create a new prospect')

@section('topbar-actions')
    <a href="{{ route('employee.prospects.index') }}" class="btn-crm-edit">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
<div class="crm-card" style="max-width:600px">
    <form method="POST" action="{{ route('employee.prospects.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="crm-label">Prénom</label>
                <input type="text" name="prenom" class="crm-form-control" value="{{ old('prenom') }}" required>
            </div>
            <div class="col-md-6">
                <label class="crm-label">Nom</label>
                <input type="text" name="nom" class="crm-form-control" value="{{ old('nom') }}" required>
            </div>
            <div class="col-md-6">
                <label class="crm-label">Email</label>
                <input type="email" name="email" class="crm-form-control" value="{{ old('email') }}">
            </div>
            <div class="col-md-6">
                <label class="crm-label">Téléphone</label>
                <input type="text" name="telephone" class="crm-form-control" value="{{ old('telephone') }}">
            </div>
            <div class="col-md-6">
                <label class="crm-label">Source</label>
                <select name="source" class="crm-form-control">
                    <option value="">-- Choisir --</option>
                    <option value="Website">Website</option>
                    <option value="Référence">Référence</option>
                    <option value="Appel">Appel</option>
                    <option value="Email">Email</option>
                    <option value="Autre">Autre</option>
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