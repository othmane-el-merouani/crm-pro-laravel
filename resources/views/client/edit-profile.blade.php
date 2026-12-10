@extends('layouts.client')
@section('title', 'Edit Profile')
@section('subtitle', 'Update your account information')

@section('topbar-actions')
    <a href="{{ route('client.profile') }}" class="btn-crm-edit" style="background:rgba(56,249,215,0.15);color:var(--accent);border:none;border-radius:8px;padding:8px 16px;font-size:13px;text-decoration:none;display:inline-flex;align-items:center;gap:6px">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="crm-card">
            <div style="display:flex;align-items:center;gap:16px;margin-bottom:28px;padding-bottom:20px;border-bottom:1px solid var(--border)">
                <div style="width:56px;height:56px;background:linear-gradient(135deg,var(--accent),var(--accent2));border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:22px;font-weight:800;color:#0a0a0f">
                    {{ strtoupper(substr(session('user_name'), 0, 1)) }}
                </div>
                <div>
                    <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:18px">Edit Profile</div>
                    <div style="color:var(--text-muted);font-size:13px">Update your personal information</div>
                </div>
            </div>

            <form method="POST" action="{{ route('client.profile.update') }}">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="crm-label">Full Name</label>
                        <input type="text" name="name" class="crm-form-control"
                               value="{{ old('name', $client->user->name) }}" required>
                        @error('name')
                            <div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="crm-label">Email</label>
                        <input type="email" name="email" class="crm-form-control"
                               value="{{ old('email', $client->user->email) }}" required>
                        @error('email')
                            <div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>
                        @enderror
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
                        <label class="crm-label">Address</label>
                        <input type="text" name="address" class="crm-form-control"
                               value="{{ old('address', $client->adresse->rue ?? '') }}">
                    </div>
                    <div class="col-12" style="margin-top:8px">
                        <button type="submit" class="btn-crm-primary" style="background:var(--accent);color:#0a0a0f">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection