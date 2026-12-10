@extends('layouts.employee')
@section('title', 'Add Client')
@section('subtitle', 'Create a new client account')

@section('topbar-actions')
    <a href="{{ route('employee.clients.index') }}" class="btn-crm-edit">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
<div class="crm-card" style="max-width:600px">
    <form method="POST" action="{{ route('employee.clients.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="crm-label">Full Name</label>
                <input type="text" name="name" class="crm-form-control" value="{{ old('name') }}" required>
                @error('name')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="crm-label">Email</label>
                <input type="email" name="email" class="crm-form-control" value="{{ old('email') }}" required>
                @error('email')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="crm-label">Password</label>
                <input type="password" name="password" class="crm-form-control" required>
                @error('password')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="crm-label">Phone</label>
                <input type="text" name="phone" class="crm-form-control" value="{{ old('phone') }}">
            </div>
            <div class="col-md-6">
                <label class="crm-label">Company</label>
                <input type="text" name="company" class="crm-form-control" value="{{ old('company') }}">
            </div>
            <div class="col-md-6">
                <label class="crm-label">City (Ville)</label>
                <input type="text" name="ville" class="crm-form-control" value="{{ old('ville') }}">
            </div>
            <div class="col-md-6">
                <label class="crm-label">Rue / Address</label>
                <input type="text" name="rue" class="crm-form-control" value="{{ old('rue') }}">
            </div>
            <div class="col-md-6">
                <label class="crm-label">Pays</label>
                <input type="text" name="pays" class="crm-form-control" value="{{ old('pays', 'Maroc') }}">
            </div>
            <div class="col-md-6">
                <label class="crm-label">Code Postal</label>
                <input type="text" name="code_postal" class="crm-form-control" value="{{ old('code_postal') }}">
            </div>
            <div class="col-12" style="margin-top:8px">
                <button type="submit" class="btn-crm-primary">
                    <i class="fas fa-plus"></i> Create Client
                </button>
            </div>
        </div>
    </form>
</div>
@endsection