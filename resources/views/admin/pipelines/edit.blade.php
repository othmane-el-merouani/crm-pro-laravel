@extends('layouts.admin')
@section('title', 'Edit Pipeline')
@section('subtitle', 'Update pipeline stages')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <a href="{{ route('admin.pipelines.index') }}" style="color:var(--text-muted);text-decoration:none">Pipelines</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span style="color:var(--accent)">Edit</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.pipelines.index') }}" class="btn-crm-edit">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
<div class="crm-card" style="max-width:560px">
    <form method="POST" action="{{ route('admin.pipelines.update', $pipeline) }}">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-12">
                <label class="crm-label">Pipeline Name</label>
                <input type="text" name="nom" class="crm-form-control"
                       value="{{ old('nom', $pipeline->nom) }}" required>
            </div>
            <div class="col-12">
                <label class="crm-label">Stages (comma separated)</label>
                <input type="text" name="etapes" class="crm-form-control"
                       value="{{ old('etapes', implode(', ', $pipeline->etapes)) }}" required>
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