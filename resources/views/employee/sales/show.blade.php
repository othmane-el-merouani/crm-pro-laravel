@extends('layouts.employee')
@section('title', 'Sale #' . $sale->id)
@section('subtitle', 'Sale details')

@section('topbar-actions')
    <a href="{{ route('employee.sales.index') }}" class="btn-crm-edit">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="crm-card">
            <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:20px">Sale Info</h6>
            <div style="margin-bottom:14px">
                <div class="crm-label">Client</div>
                <div style="font-weight:500">{{ $sale->client->user->name ?? 'N/A' }}</div>
                <div style="font-size:12px;color:var(--text-muted)">{{ $sale->client->company ?? '' }}</div>
            </div>
            <div style="margin-bottom:14px">
                <div class="crm-label">Status</div>
                <span class="badge-{{ $sale->status }}">{{ ucfirst($sale->status) }}</span>
            </div>
            <div style="margin-bottom:14px">
                <div class="crm-label">Date</div>
                <div>{{ $sale->created_at->format('M d, Y H:i') }}</div>
            </div>
            @if($sale->invoice)
            <div style="margin-bottom:14px">
                <div class="crm-label">Invoice</div>
                <div style="color:var(--accent3);font-weight:600">{{ $sale->invoice->invoice_number }}</div>
                <span class="badge-{{ $sale->invoice->status }}">{{ ucfirst($sale->invoice->status) }}</span>
            </div>
            @endif
            <hr style="border-color:var(--border);margin:16px 0">
            <div style="font-size:13px;color:var(--text-muted);margin-bottom:4px">TOTAL</div>
            <div style="font-family:'Syne',sans-serif;font-size:28px;font-weight:800;color:var(--accent)">
                {{ number_format($sale->total, 2) }} MAD
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="crm-card">
            <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:16px">Products</h6>
            <table class="crm-table">
                <thead>
                    <tr><th>Product</th><th>Unit Price</th><th>Qty</th><th style="text-align:right">Subtotal</th></tr>
                </thead>
                <tbody>
                    @foreach($sale->items as $item)
                    <tr>
                        <td>{{ $item->product->name ?? 'N/A' }}</td>
                        <td>{{ number_format($item->unit_price, 2) }} MAD</td>
                        <td>× {{ $item->quantity }}</td>
                        <td style="text-align:right;font-weight:700;color:var(--accent)">{{ number_format($item->subtotal, 2) }} MAD</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="text-align:right;padding:16px;color:var(--text-muted)">TOTAL</td>
                        <td style="text-align:right;padding:16px;font-family:'Syne',sans-serif;font-size:20px;font-weight:800;color:var(--accent)">
                            {{ number_format($sale->total, 2) }} MAD
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection