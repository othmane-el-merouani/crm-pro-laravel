@extends('layouts.admin')
@section('title', 'Add Product')
@section('subtitle', 'Create a new product or service')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <a href="{{ route('admin.products.index') }}" style="color:var(--text-muted);text-decoration:none">Products</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span style="color:var(--accent)">New Product</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.products.index') }}" class="btn-crm-edit">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
<div class="crm-card" style="max-width:600px">
    <form method="POST" action="{{ route('admin.products.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-8">
                <label class="crm-label">Product Name</label>
                <input type="text" name="name" class="crm-form-control"
                       value="{{ old('name') }}" placeholder="e.g. iPhone 15 Pro" required>
                @error('name')<div style="color:var(--accent2);font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="crm-label">Category</label>
                <select name="category_id" class="crm-form-control" required>
                    <option value="">Select...</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')<div style="color:var(--accent2);font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="crm-label">Description</label>
                <textarea name="description" class="crm-form-control" rows="3"
                          placeholder="Product description...">{{ old('description') }}</textarea>
            </div>
            <div class="col-md-4">
                <label class="crm-label">Price (MAD)</label>
                <input type="number" name="price" class="crm-form-control"
                       value="{{ old('price') }}" placeholder="0.00" step="0.01" min="0" required>
                @error('price')<div style="color:var(--accent2);font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="crm-label">Stock</label>
                <input type="number" name="stock" class="crm-form-control"
                       value="{{ old('stock', 0) }}" placeholder="0" min="0" required>
                @error('stock')<div style="color:var(--accent2);font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="crm-label">Status</label>
                <select name="status" class="crm-form-control">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div class="col-12" style="margin-top:8px">
                <button type="submit" class="btn-crm-primary">
                    <i class="fas fa-plus"></i> Create Product
                </button>
            </div>
        </div>
    </form>
</div>
@endsection