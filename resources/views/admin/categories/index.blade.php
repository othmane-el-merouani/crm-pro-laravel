@extends('layouts.admin')
@section('title', 'Categories')
@section('subtitle', 'Manage product categories')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span>Categories</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.categories.create') }}" class="btn-crm-primary">
        <i class="fas fa-plus"></i> Add Category
    </a>
@endsection

@section('content')
<div class="crm-card">
    <table class="crm-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Products</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:10px">
                        <div style="width:32px;height:32px;background:linear-gradient(135deg,#43e97b,#4facfe);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:14px">
                            🏷️
                        </div>
                        <strong>{{ $category->name }}</strong>
                    </div>
                </td>
                <td style="color:var(--text-muted)">{{ $category->description ?? '—' }}</td>
                <td>
                    <span style="background:rgba(108,99,255,0.15);color:var(--accent);padding:4px 10px;border-radius:20px;font-size:12px">
                        {{ $category->products_count }} products
                    </span>
                </td>
                <td style="color:var(--text-muted)">{{ $category->created_at->format('M d, Y') }}</td>
                <td>
                    <div style="display:flex;gap:6px">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="btn-crm-edit">
                            <i class="fas fa-pen"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                              onsubmit="return confirm('Delete this category?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-crm-danger">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center;color:var(--text-muted);padding:40px">
                    <i class="fas fa-tags" style="font-size:32px;margin-bottom:12px;display:block;opacity:0.3"></i>
                    No categories yet. <a href="{{ route('admin.categories.create') }}" style="color:var(--accent)">Add one!</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection