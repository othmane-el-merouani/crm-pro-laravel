@extends('layouts.client')
@section('title', 'Dashboard')
@section('subtitle', 'Your account overview')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon teal"><i class="fas fa-shopping-bag"></i></div>
            <div class="stat-value">{{ $totalPurchases }}</div>
            <div class="stat-label">Total Purchases</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon purple"><i class="fas fa-wallet"></i></div>
            <div class="stat-value" style="font-size: {{ strlen(number_format($totalSpent, 0)) > 7 ? '20px' : (strlen(number_format($totalSpent, 0)) > 5 ? '24px' : '32px') }}">
                {{ number_format($totalSpent, 0) }}
            </div>
            <div class="stat-label">Total Spent (MAD)</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon pink"><i class="fas fa-file-invoice"></i></div>
            <div class="stat-value">{{ $pendingInvoices }}</div>
            <div class="stat-label">Pending Invoices</div>
        </div>
    </div>
</div>

<div class="crm-card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
        <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin:0">Recent Purchases</h6>
        <a href="{{ route('client.purchases') }}" style="color:var(--accent);font-size:13px">View all →</a>
    </div>
    <table class="crm-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Products</th>
                <th>Total</th>
                <th>Status</th>
                <th>Invoice</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentSales as $sale)
            <tr>
                <td style="color:var(--text-muted)">#{{ $sale->id }}</td>
                <td>
                    <div style="font-size:13px">
                        {{ $sale->items->pluck('product.name')->filter()->join(', ') }}
                    </div>
                </td>
                <td style="font-weight:700;color:var(--accent)">{{ number_format($sale->total, 2) }} MAD</td>
                <td><span class="badge-{{ $sale->status }}">{{ ucfirst($sale->status) }}</span></td>
                <td>
                    @if($sale->invoice)
                        <a href="{{ route('client.invoices') }}" style="color:var(--accent2);font-size:12px;text-decoration:none;font-weight:600">
                            {{ $sale->invoice->invoice_number }}
                        </a>
                    @else
                        <span style="color:var(--text-muted)">—</span>
                    @endif
                </td>
                <td style="color:var(--text-muted)">{{ $sale->created_at->format('M d, Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center;color:var(--text-muted);padding:40px">
                    No purchases yet.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection