@extends('layouts.admin')
@section('title', 'Sales')
@section('subtitle', 'All sales transactions')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span>Sales</span>
@endsection

@section('topbar-actions')

    <a href="{{ route('admin.sales.export') }}" class="btn-crm-edit">
        <i class="fas fa-download"></i> Export CSV
    </a>

    <a href="{{ route('admin.sales.create') }}" class="btn-crm-primary">
        <i class="fas fa-plus"></i> New Sale
    </a>
@endsection

@section('content')
<div class="crm-card">

    <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px">
        <div style="position:relative;flex:1;max-width:360px">
            <i class="fas fa-search" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:13px"></i>
            <input type="text" id="search-input" placeholder="Search by client or status..."
                   class="crm-form-control" style="padding-left:36px"
                   value="{{ request('search') }}">
        </div>
        @if(request('search'))
        <a href="{{ route('admin.sales.index') }}" class="btn-crm-edit">
            <i class="fas fa-times"></i> Clear
        </a>
        @endif
        <div style="color:var(--text-muted);font-size:13px;margin-left:auto">
            {{ $sales->total() }} sale{{ $sales->total() > 1 ? 's' : '' }}
        </div>
    </div>

    <table class="crm-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Client</th>
                <th>Employee</th>
                <th>Total</th>
                <th>Status</th>
                <th>Invoice</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sales as $sale)
            <tr>
                <td style="color:var(--text-muted);font-size:12px">#{{ $sale->id }}</td>
                <td>
                    <div style="font-weight:500">{{ $sale->client->user->name ?? 'N/A' }}</div>
                    <div style="font-size:12px;color:var(--text-muted)">{{ $sale->client->company ?? '' }}</div>
                </td>
                <td style="color:var(--text-muted)">{{ $sale->employee->name ?? 'N/A' }}</td>
                <td style="font-family:'Syne',sans-serif;font-weight:700">
                    {{ number_format($sale->total, 2) }} <span style="color:var(--text-muted);font-size:11px">MAD</span>
                </td>
                <td><span class="badge-{{ $sale->status }}">{{ ucfirst($sale->status) }}</span></td>
                <td>
                    @if($sale->invoice)
                        <a href="{{ route('admin.invoices.show', $sale->invoice) }}" style="color:var(--accent);font-size:12px;text-decoration:none">
                            {{ $sale->invoice->invoice_number }}
                        </a>
                    @else
                        <span style="color:var(--text-muted);font-size:12px">—</span>
                    @endif
                </td>
                <td style="color:var(--text-muted)">{{ $sale->created_at->format('M d, Y') }}</td>
                <td>
                    <div style="display:flex;gap:6px">
                        <a href="{{ route('admin.sales.show', $sale) }}" class="btn-crm-edit">
                            <i class="fas fa-eye"></i> View
                        </a>
                        <form method="POST" action="{{ route('admin.sales.destroy', $sale) }}"
                              onsubmit="return confirm('Delete this sale?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-crm-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center;color:var(--text-muted);padding:40px">
                    <i class="fas fa-shopping-cart" style="font-size:32px;margin-bottom:12px;display:block;opacity:0.3"></i>
                    @if(request('search'))
                        No sales found for "{{ request('search') }}".
                        <a href="{{ route('admin.sales.index') }}" style="color:var(--accent)">Clear search</a>
                    @else
                        No sales yet. <a href="{{ route('admin.sales.create') }}" style="color:var(--accent)">Create one!</a>
                    @endif
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($sales->hasPages())
    <div style="padding:16px;border-top:1px solid var(--border)">
        {{ $sales->links('pagination::simple-bootstrap-5') }}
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