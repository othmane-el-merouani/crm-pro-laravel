@extends('layouts.admin')
@section('title', 'My Profile')
@section('subtitle', 'Manage your account settings')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span>My Profile</span>
@endsection

@section('content')
<div class="row g-4">

    {{-- Left — Avatar card --}}
    <div class="col-md-4">
        <div class="crm-card" style="text-align:center">
            <div style="width:80px;height:80px;background:linear-gradient(135deg,var(--accent),var(--accent2));border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-size:32px;font-weight:800;margin:0 auto 16px">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:18px">{{ $user->name }}</div>
            <div style="color:var(--text-muted);font-size:13px;margin-top:4px">{{ $user->email }}</div>
            <div style="margin-top:12px">
                <span class="badge-active">Admin</span>
            </div>
            <hr style="border-color:var(--border);margin:20px 0">
            <div style="text-align:left">
                <div style="font-size:12px;color:var(--text-muted);margin-bottom:4px">Member since</div>
                <div style="font-size:14px">{{ $user->created_at->format('M d, Y') }}</div>
            </div>
        </div>
    </div>

    {{-- Right — Edit form --}}
    <div class="col-md-8">
        <div class="crm-card">
            <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:24px">Account Information</h6>

            <form method="POST" action="{{ route('admin.profile.update') }}">
                @csrf @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="crm-label">Full Name</label>
                        <input type="text" name="name" class="crm-form-control"
                               value="{{ old('name', $user->name) }}" required>
                        @error('name')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="crm-label">Email Address</label>
                        <input type="email" name="email" class="crm-form-control"
                               value="{{ old('email', $user->email) }}" required>
                        @error('email')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
                    </div>
                </div>

                <hr style="border-color:var(--border);margin:24px 0">
                <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:16px">
                    Change Password
                    <span style="font-size:12px;color:var(--text-muted);font-weight:400;margin-left:8px">Leave blank to keep current</span>
                </h6>

                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="crm-label">Current Password</label>
                        <input type="password" name="current_password" class="crm-form-control"
                               placeholder="Enter current password to change it">
                        @error('current_password')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="crm-label">New Password</label>
                        <input type="password" name="password" class="crm-form-control"
                               placeholder="Min. 6 characters">
                        @error('password')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="crm-label">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="crm-form-control"
                               placeholder="Repeat new password">
                    </div>
                </div>

                <div style="margin-top:24px">
                    <button type="submit" class="btn-crm-primary">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection