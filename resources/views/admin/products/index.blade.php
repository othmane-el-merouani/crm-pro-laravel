@extends('layouts.admin')
@section('title', 'Products')
@section('subtitle', 'Manage your products & services')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span>Products</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.products.create') }}" class="btn-crm-primary">
        <i class="fas fa-plus"></i> Add Product
    </a>
@endsection

@section('content')
<div class="crm-card">

    <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px">
    <div style="position:relative;flex:1;max-width:360px">
        <i class="fas fa-search" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:13px"></i>
        <input type="text" id="search-input" placeholder="Search by name, category..."
               class="crm-form-control" style="padding-left:36px"
               value="{{ request('search') }}">
    </div>
    @if(request('search'))
    <a href="{{ route('admin.products.index') }}" class="btn-crm-edit">
        <i class="fas fa-times"></i> Clear
    </a>
    @endif
    <div style="color:var(--text-muted);font-size:13px;margin-left:auto">
        {{ $products->total() }} product{{ $products->total() > 1 ? 's' : '' }}
    </div>
</div>


    <table class="crm-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:10px">
                        <div style="width:36px;height:36px;background:linear-gradient(135deg,#4facfe,#43e97b);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0">
                            📦
                        </div>
                        <div>
                            <div style="font-weight:500">{{ $product->name }}</div>
                            <div style="font-size:12px;color:var(--text-muted)">{{ Str::limit($product->description, 40) }}</div>
                        </div>
                    </div>
                </td>
                <td>
                    <span style="background:rgba(79,172,254,0.15);color:#4facfe;padding:4px 10px;border-radius:20px;font-size:12px">
                        {{ $product->category->name ?? '—' }}
                    </span>
                </td>
                <td style="font-family:'Syne',sans-serif;font-weight:700">
                    {{ number_format($product->price, 2) }} <span style="color:var(--text-muted);font-size:11px">MAD</span>
                </td>
                <td>
                    <span style="color: {{ $product->stock > 10 ? 'var(--accent3)' : ($product->stock > 0 ? '#ffc107' : 'var(--accent2)') }}">
                        {{ $product->stock }} units
                    </span>
                </td>
                <td><span class="badge-{{ $product->status }}">{{ ucfirst($product->status) }}</span></td>
                <td>
                    <div style="display:flex;gap:6px">
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn-crm-edit">
                            <i class="fas fa-pen"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                              onsubmit="return confirm('Delete this product?')">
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
                <td colspan="6" style="text-align:center;color:var(--text-muted);padding:40px">
                    <i class="fas fa-box" style="font-size:32px;margin-bottom:12px;display:block;opacity:0.3"></i>
                    No products yet. <a href="{{ route('admin.products.create') }}" style="color:var(--accent)">Add one!</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($products->hasPages())
    <div style="padding:16px;border-top:1px solid var(--border)">
        {{ $products->links('pagination::simple-bootstrap-5') }}
    </div>
    @endif

</div>

<script>
let searchTimer;
const searchInput = document.getElementById('search-input');
if (window.location.search.includes('search=')) {
    searchInput.focus();
    const val = searchInput.value;
    searchInput.value = '';
    searchInput.value = val;
}
searchInput.addEventListener('input', function() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        const val = this.value.trim();
        const url = new URL(window.location.href);
        if (val) { url.searchParams.set('search', val); }
        else { url.searchParams.delete('search'); }
        window.location.href = url.toString();
    }, 600);
});
</script>

@endsection