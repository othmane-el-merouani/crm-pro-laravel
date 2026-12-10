@extends('layouts.admin')
@section('title', 'Add Client')
@section('subtitle', 'Create a new client account')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <a href="{{ route('admin.clients.index') }}" style="color:var(--text-muted);text-decoration:none">Clients</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span style="color:var(--accent)">New Client</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.clients.index') }}" class="btn-crm-edit">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
<div class="crm-card" style="max-width:700px">
    <form method="POST" action="{{ route('admin.clients.store') }}">
        @csrf

        <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:16px">
            Personal Information
        </h6>
        <div class="row g-3 mb-4">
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
                <label class="crm-label">Notes</label>
                <input type="text" name="notes" class="crm-form-control" value="{{ old('notes') }}">
            </div>
        </div>

        <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:16px;padding-top:16px;border-top:1px solid var(--border)">
            <i class="fas fa-map-marker-alt" style="color:var(--accent)"></i> Address
        </h6>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="crm-label">Country</label>
                <input type="text" name="pays" class="crm-form-control" value="{{ old('pays', 'Maroc') }}">
            </div>
            <div class="col-md-6">
                <label class="crm-label">City</label>
                <input type="text" name="ville" class="crm-form-control" value="{{ old('ville') }}">
            </div>
            <div class="col-md-6">
                <label class="crm-label">District (Quartier)</label>
                <input type="text" name="quartier" class="crm-form-control" value="{{ old('quartier') }}">
            </div>
            <div class="col-md-6">
                <label class="crm-label">Postal Code</label>
                <input type="text" name="code_postal" class="crm-form-control" value="{{ old('code_postal') }}">
            </div>
            <div class="col-12">
                <label class="crm-label">Street (Rue)</label>
                <input type="text" name="rue" class="crm-form-control" value="{{ old('rue') }}">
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