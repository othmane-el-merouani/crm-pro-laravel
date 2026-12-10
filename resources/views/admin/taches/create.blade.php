@extends('layouts.admin')
@section('title', 'New Task')
@section('subtitle', 'Create a CRM task')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <a href="{{ route('admin.taches.index') }}" style="color:var(--text-muted);text-decoration:none">Tasks</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span style="color:var(--accent)">New Task</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.taches.index') }}" class="btn-crm-edit">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
<div class="crm-card" style="max-width:600px">
    <form method="POST" action="{{ route('admin.taches.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-12">
                <label class="crm-label">Title *</label>
                <input type="text" name="titre" class="crm-form-control"
                       placeholder="ex: Follow up with prospect"
                       value="{{ old('titre') }}" required>
                @error('titre')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="crm-label">Description</label>
                <textarea name="description" class="crm-form-control" rows="3"
                          placeholder="Task details...">{{ old('description') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="crm-label">Assigned To *</label>
                <select name="owner_id" class="crm-form-control" required>
                    <option value="">Select user...</option>
                    @foreach($owners as $owner)
                    <option value="{{ $owner->id }}" {{ old('owner_id') == $owner->id ? 'selected' : '' }}>
                        {{ $owner->name }}
                    </option>
                    @endforeach
                </select>
                @error('owner_id')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="crm-label">Due Date</label>
                <input type="date" name="date_echeance" class="crm-form-control"
                       value="{{ old('date_echeance') }}">
            </div>
            <div class="col-md-6">
                <label class="crm-label">Priority</label>
                <select name="priorite" class="crm-form-control">
                    @foreach(['basse','normale','haute','urgente'] as $p)
                    <option value="{{ $p }}" {{ old('priorite', 'normale') === $p ? 'selected' : '' }}>
                        {{ ucfirst($p) }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="crm-label">Status</label>
                <select name="statut" class="crm-form-control">
                    @foreach(['a_faire','en_cours','terminee','annulee'] as $s)
                    <option value="{{ $s }}" {{ old('statut', 'a_faire') === $s ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_',' ',$s)) }}
                    </option>
                    @endforeach
                </select>
            </div>

            {{-- Optional link to object --}}
            <div class="col-12" style="border-top:1px solid var(--border);padding-top:16px;margin-top:4px">
                <label class="crm-label">Link to (optional)</label>
                <div class="row g-2">
                    <div class="col-md-6">
                        <select name="objet_type" class="crm-form-control">
                            <option value="">No link</option>
                            @foreach($types as $class => $label)
                            <option value="{{ $class }}" {{ old('objet_type') === $class ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <input type="number" name="objet_id" class="crm-form-control"
                               placeholder="ID (ex: 3)"
                               value="{{ old('objet_id') }}">
                    </div>
                </div>
                <div style="font-size:11px;color:var(--text-muted);margin-top:4px">
                    Select the type then enter the ID of the record to link this task to
                </div>
            </div>

            <div class="col-12" style="margin-top:8px">
                <button type="submit" class="btn-crm-primary">
                    <i class="fas fa-plus"></i> Create Task
                </button>
            </div>
        </div>
    </form>
</div>
@endsection