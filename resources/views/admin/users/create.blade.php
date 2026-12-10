@extends('layouts.admin')
@section('title', 'Add Employee')
@section('subtitle', 'Create a new team member')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <a href="{{ route('admin.users.index') }}" style="color:var(--text-muted);text-decoration:none">Employees</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span style="color:var(--accent)">New Employee</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.users.index') }}" class="btn-crm-edit">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
<div class="crm-card" style="max-width:600px">
    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="crm-label">Full Name</label>
                <input type="text" name="name" class="crm-form-control"
                       value="{{ old('name') }}" placeholder="Ahmed Benali" required>
                @error('name')<div style="color:var(--accent2);font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="crm-label">Email Address</label>
                <input type="email" name="email" class="crm-form-control"
                       value="{{ old('email') }}" placeholder="ahmed@company.com" required>
                @error('email')<div style="color:var(--accent2);font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="crm-label">Password</label>
                <input type="password" name="password" class="crm-form-control"
                       placeholder="Min. 6 characters" required>
                @error('password')<div style="color:var(--accent2);font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="crm-label">Phone</label>
                <input type="text" name="phone" class="crm-form-control"
                       value="{{ old('phone') }}" placeholder="0612345678">
            </div>
            <div class="col-md-6">
                <label class="crm-label">Status</label>
                <select name="status" class="crm-form-control">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div class="col-12" style="margin-top:8px">
                <button type="submit" class="btn-crm-primary">
                    <i class="fas fa-plus"></i> Create Employee
                </button>
            </div>
        </div>
    </form>
</div>
@endsection