@extends('layouts.admin')
@section('title', 'Edit Team')
@section('subtitle', 'Update team information')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <a href="{{ route('admin.equipes.index') }}" style="color:var(--text-muted);text-decoration:none">Sales Teams</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span style="color:var(--accent)">Edit</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.equipes.index') }}" class="btn-crm-edit">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
<div class="crm-card" style="max-width:500px">
    <form method="POST" action="{{ route('admin.equipes.update', $equipe) }}">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-12">
                <label class="crm-label">Team Name</label>
                <input type="text" name="nom" class="crm-form-control"
                       value="{{ old('nom', $equipe->nom) }}" required>
            </div>
            <div class="col-12">
                <label class="crm-label">Manager</label>
                <select name="manager_id" class="crm-form-control" required>
                    <option value="">Select manager...</option>
                    @foreach($managers as $manager)
                    <option value="{{ $manager->id }}" {{ $equipe->manager_id == $manager->id ? 'selected' : '' }}>
                        {{ $manager->name }} ({{ $manager->email }})
                    </option>
                    @endforeach
                </select>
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