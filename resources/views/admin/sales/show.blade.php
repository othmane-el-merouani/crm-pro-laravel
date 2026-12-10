@extends('layouts.admin')
@section('title', 'Sale #{{ $sale->id }}')
@section('subtitle', 'Sale details and invoice')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <a href="{{ route('admin.sales.index') }}" style="color:var(--text-muted);text-decoration:none">Sales</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span style="color:var(--accent)">#{{ $sale->id }}</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.sales.index') }}" class="btn-crm-edit">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="crm-card">
            <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:20px">Sale Info</h6>

            <div style="margin-bottom:14px">
                <div class="crm-label">Sale ID</div>
                <div style="font-family:'Syne',sans-serif;font-weight:700">#{{ $sale->id }}</div>
            </div>
            <div style="margin-bottom:14px">
                <div class="crm-label">Client</div>
                <div>{{ $sale->client->user->name ?? 'N/A' }}</div>
                <div style="font-size:12px;color:var(--text-muted)">{{ $sale->client->company ?? '' }}</div>
            </div>
            <div style="margin-bottom:14px">
                <div class="crm-label">Employee</div>
                <div>{{ $sale->employee->name ?? 'N/A' }}</div>
            </div>
            <div style="margin-bottom:14px">
                <div class="crm-label">Status</div>
                <span class="badge-{{ $sale->status }}">{{ ucfirst($sale->status) }}</span>
            </div>
            <div style="margin-bottom:14px">
                <div class="crm-label">Date</div>
                <div>{{ $sale->created_at->format('M d, Y H:i') }}</div>
            </div>
            @if($sale->notes)
            <div style="margin-bottom:14px">
                <div class="crm-label">Notes</div>
                <div style="color:var(--text-muted)">{{ $sale->notes }}</div>
            </div>
            @endif

            <hr style="border-color:var(--border);margin:16px 0">

            <div style="font-size:13px;color:var(--text-muted);margin-bottom:4px">TOTAL</div>
            <div style="font-family:'Syne',sans-serif;font-size:28px;font-weight:800;color:var(--accent)">
                {{ number_format($sale->total, 2) }} MAD
            </div>
        </div>

        @if($sale->invoice)
        <div class="crm-card" style="margin-top:16px">
            <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:16px">Invoice</h6>
            <div style="margin-bottom:10px">
                <div class="crm-label">Invoice Number</div>
                <div style="color:var(--accent);font-weight:600">{{ $sale->invoice->invoice_number }}</div>
            </div>
            <div style="margin-bottom:10px">
                <div class="crm-label">Status</div>
                <span class="badge-{{ $sale->invoice->status }}">{{ ucfirst($sale->invoice->status) }}</span>
            </div>
            <div>
                <div class="crm-label">Due Date</div>
                <div>{{ $sale->invoice->due_date ? \Carbon\Carbon::parse($sale->invoice->due_date)->format('M d, Y') : '—' }}</div>
            </div>
        </div>
        @endif
    </div>

    <div class="col-md-8">
        <div class="crm-card">
            <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:16px">Products Ordered</h6>
            <table class="crm-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sale->items as $item)
                    <tr>
                        <td>
                            <div style="font-weight:500">{{ $item->product->name ?? 'N/A' }}</div>
                            <div style="font-size:12px;color:var(--text-muted)">{{ $item->product->category->name ?? '' }}</div>
                        </td>
                        <td>{{ number_format($item->unit_price, 2) }} MAD</td>
                        <td>× {{ $item->quantity }}</td>
                        <td style="font-weight:700;color:var(--accent)">{{ number_format($item->subtotal, 2) }} MAD</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="text-align:right;font-weight:600;padding:16px">TOTAL</td>
                        <td style="font-family:'Syne',sans-serif;font-size:20px;font-weight:800;color:var(--accent);padding:16px">
                            {{ number_format($sale->total, 2) }} MAD
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection