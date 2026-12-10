@extends('layouts.employee')
@section('title', 'Edit Client')
@section('subtitle', 'Update client information')

@section('topbar-actions')
    <a href="{{ route('employee.clients.index') }}" class="btn-crm-edit">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
<div class="crm-card" style="max-width:600px">
    <form method="POST" action="{{ route('employee.clients.update', $client) }}">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="crm-label">Full Name</label>
                <input type="text" name="name" class="crm-form-control"
                       value="{{ old('name', $client->user->name) }}" required>
            </div>
            <div class="col-md-6">
                <label class="crm-label">Email</label>
                <input type="email" name="email" class="crm-form-control"
                       value="{{ old('email', $client->user->email) }}" required>
            </div>
            <div class="col-md-6">
                <label class="crm-label">Phone</label>
                <input type="text" name="phone" class="crm-form-control"
                       value="{{ old('phone', $client->user->phone) }}">
            </div>
            <div class="col-md-6">
                <label class="crm-label">Company</label>
                <input type="text" name="company" class="crm-form-control"
                       value="{{ old('company', $client->company) }}">
            </div>
            <div class="col-md-6">
                <label class="crm-label">City</label>
                <input type="text" name="city" class="crm-form-control"
                       value="{{ old('city', $client->adresse->ville ?? '') }}">
            </div>
            <div class="col-md-6">
                <label class="crm-label">Address (Rue)</label>
                <input type="text" name="rue" class="crm-form-control"
                       value="{{ old('rue', $client->adresse->rue ?? '') }}">
            </div>
            <div class="col-md-6">
                <label class="crm-label">Pays</label>
                <input type="text" name="pays" class="crm-form-control"
                       value="{{ old('pays', $client->adresse->pays ?? '') }}">
            </div>
            <div class="col-md-6">
                <label class="crm-label">Code Postal</label>
                <input type="text" name="code_postal" class="crm-form-control"
                       value="{{ old('code_postal', $client->adresse->code_postal ?? '') }}">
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