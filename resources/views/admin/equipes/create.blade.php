@extends('layouts.admin')
@section('title', 'New Sales Team')
@section('subtitle', 'Create a new team')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <a href="{{ route('admin.equipes.index') }}" style="color:var(--text-muted);text-decoration:none">Sales Teams</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span style="color:var(--accent)">New Team</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.equipes.index') }}" class="btn-crm-edit">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
<div class="crm-card" style="max-width:500px">
    <form method="POST" action="{{ route('admin.equipes.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-12">
                <label class="crm-label">Team Name</label>
                <input type="text" name="nom" class="crm-form-control"
                       placeholder="ex: North Region Team"
                       value="{{ old('nom') }}" required>
                @error('nom')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="crm-label">Manager</label>
                <select name="manager_id" class="crm-form-control" required>
                    <option value="">Select manager...</option>
                    @foreach($managers as $manager)
                    <option value="{{ $manager->id }}" {{ old('manager_id') == $manager->id ? 'selected' : '' }}>
                        {{ $manager->name }} ({{ $manager->email }})
                    </option>
                    @endforeach
                </select>
                @error('manager_id')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>
            <div class="col-12" style="margin-top:8px">
                <button type="submit" class="btn-crm-primary">
                    <i class="fas fa-plus"></i> Create Team
                </button>
            </div>
        </div>
    </form>
</div>
@endsection