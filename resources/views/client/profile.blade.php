@extends('layouts.client')
@section('title', 'My Profile')
@section('subtitle', 'Your account information')

@section('topbar-actions')
    <a href="{{ route('client.profile.edit') }}" class="btn-crm-primary" style="background:var(--accent);color:#0a0a0f;border:none;border-radius:10px;padding:9px 18px;font-size:13px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px">
        <i class="fas fa-pen"></i> Edit Profile
    </a>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="crm-card" style="text-align:center">
            <div style="width:80px;height:80px;background:linear-gradient(135deg,var(--accent),var(--accent2));border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:32px;font-weight:800;color:#0a0a0f;margin:0 auto 16px">
                {{ strtoupper(substr(session('user_name'), 0, 1)) }}
            </div>
            <div style="font-family:'Syne',sans-serif;font-size:20px;font-weight:700">
                {{ $client->user->name }}
            </div>
            <div style="color:var(--text-muted);font-size:13px;margin-top:4px">
                {{ $client->user->email }}
            </div>
            <div style="margin-top:12px">
                <span class="badge-completed">Client</span>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="crm-card">
            <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:20px">Account Details</h6>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="crm-label">Full Name</div>
                    <div style="font-weight:500">{{ $client->user->name }}</div>
                </div>
                <div class="col-md-6">
                    <div class="crm-label">Email</div>
                    <div>{{ $client->user->email }}</div>
                </div>
                <div class="col-md-6">
                    <div class="crm-label">Phone</div>
                    <div>{{ $client->user->phone ?? '—' }}</div>
                </div>
                <div class="col-md-6">
                    <div class="crm-label">Company</div>
                    <div>{{ $client->company ?? '—' }}</div>
                </div>
                <div class="col-md-6">
                    <div class="crm-label">City</div>
                    <div>{{ $client->adresse->ville ?? '—' }}</div>
                </div>
                <div class="col-md-6">
                    <div class="crm-label">Address</div>
                    <div>{{ $client->adresse->rue ?? '—' }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection