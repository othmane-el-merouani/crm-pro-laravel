@extends('layouts.admin')
@section('title', 'Add Category')
@section('subtitle', 'Create a new product category')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <a href="{{ route('admin.categories.index') }}" style="color:var(--text-muted);text-decoration:none">Categories</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span style="color:var(--accent)">New Category</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.categories.index') }}" class="btn-crm-edit">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
<div class="crm-card" style="max-width:500px">
    <form method="POST" action="{{ route('admin.categories.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-12">
                <label class="crm-label">Category Name</label>
                <input type="text" name="name" class="crm-form-control"
                       value="{{ old('name') }}" placeholder="e.g. Electronics" required>
                @error('name')<div style="color:var(--accent2);font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="crm-label">Description</label>
                <textarea name="description" class="crm-form-control" rows="3"
                          placeholder="Brief description...">{{ old('description') }}</textarea>
            </div>
            <div class="col-12" style="margin-top:8px">
                <button type="submit" class="btn-crm-primary">
                    <i class="fas fa-plus"></i> Create Category
                </button>
            </div>
        </div>
    </form>
</div>
@endsection