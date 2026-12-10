@extends('layouts.admin')
@section('title', 'Invoices')
@section('subtitle', 'All generated invoices')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span>Invoices</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.invoices.export') }}" class="btn-crm-edit">
        <i class="fas fa-download"></i> Export CSV
    </a>
@endsection

@section('content')
<div class="crm-card">

    {{-- Search bar --}}
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px">
        <div style="position:relative;flex:1;max-width:360px">
            <i class="fas fa-search" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:13px"></i>
            <input type="text" id="search-input" placeholder="Search by invoice #, client or status..."
                class="crm-form-control" style="padding-left:36px"
                value="{{ request('search') }}">
        </div>
        @if(request('search'))
        <a href="{{ route('admin.invoices.index') }}" class="btn-crm-edit">
            <i class="fas fa-times"></i> Clear
        </a>
        @endif
        <div style="color:var(--text-muted);font-size:13px;margin-left:auto">
            {{ $invoices->total() }} invoice{{ $invoices->total() > 1 ? 's' : '' }}
        </div>
    </div>

    <table class="crm-table">
        <thead>
            <tr>
                <th>Invoice #</th>
                <th>Client</th>
                <th>Employee</th>
                <th>Total</th>
                <th>Status</th>
                <th>Due Date</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($invoices as $invoice)
            <tr>
                <td>
                    <span style="color:var(--accent);font-weight:600">
                        {{ $invoice->invoice_number }}
                    </span>
                </td>
                <td>
                    <div style="font-weight:500">{{ $invoice->sale->client->user->name ?? 'N/A' }}</div>
                    <div style="font-size:12px;color:var(--text-muted)">{{ $invoice->sale->client->company ?? '' }}</div>
                </td>
                <td style="color:var(--text-muted)">{{ $invoice->sale->employee->name ?? 'N/A' }}</td>
                <td style="font-family:'Syne',sans-serif;font-weight:700">
                    {{ number_format($invoice->total, 2) }}
                    <span style="color:var(--text-muted);font-size:11px">MAD</span>
                </td>
                <td>
                    <span class="badge-{{ $invoice->status }}">{{ ucfirst($invoice->status) }}</span>
                </td>
                <td style="color:var(--text-muted)">
                    {{ $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('M d, Y') : '—' }}
                </td>
                <td style="color:var(--text-muted)">{{ $invoice->created_at->format('M d, Y') }}</td>
                <td>
                    <a href="{{ route('admin.invoices.show', $invoice) }}" class="btn-crm-edit">
                        <i class="fas fa-eye"></i> View
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center;color:var(--text-muted);padding:40px">
                    <i class="fas fa-file-invoice" style="font-size:32px;margin-bottom:12px;display:block;opacity:0.3"></i>
                    No invoices yet. They are generated automatically when you create a sale.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($invoices->hasPages())
    <div style="padding:16px;border-top:1px solid var(--border)">
        {{ $invoices->links('pagination::simple-bootstrap-5') }}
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