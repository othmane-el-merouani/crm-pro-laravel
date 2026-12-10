@extends('layouts.client')
@section('title', 'My Purchases')
@section('subtitle', 'All your orders')

@section('content')
<div class="crm-card">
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
            @forelse($sales as $sale)
            <tr>
                <td style="color:var(--text-muted)">#{{ $sale->id }}</td>
                <td>
                    @foreach($sale->items as $item)
                        <div style="font-size:13px">
                            {{ $item->product->name ?? 'N/A' }}
                            <span style="color:var(--text-muted)">× {{ $item->quantity }}</span>
                        </div>
                    @endforeach
                </td>
                <td style="font-weight:700;color:var(--accent)">{{ number_format($sale->total, 2) }} MAD</td>
                <td><span class="badge-{{ $sale->status }}">{{ ucfirst($sale->status) }}</span></td>
                <td style="color:var(--accent2);font-size:12px">{{ $sale->invoice->invoice_number ?? '—' }}</td>
                <td style="color:var(--text-muted)">{{ $sale->created_at->format('M d, Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center;color:var(--text-muted);padding:40px">
                    <i class="fas fa-shopping-bag" style="font-size:32px;opacity:0.3;display:block;margin-bottom:12px"></i>
                    No purchases yet.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection