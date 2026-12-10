@extends('layouts.employee')
@section('title', 'My Sales')
@section('subtitle', 'Your sales transactions')

@section('topbar-actions')
    <a href="{{ route('employee.sales.create') }}" class="btn-crm-primary">
        <i class="fas fa-plus"></i> New Sale
    </a>
@endsection

@section('content')
<div class="crm-card">
    <table class="crm-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Client</th>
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
                <td style="color:var(--text-muted)">#{{ $sale->id }}</td>
                <td>
                    <div style="font-weight:500">{{ $sale->client->user->name ?? 'N/A' }}</div>
                    <div style="font-size:12px;color:var(--text-muted)">{{ $sale->client->company ?? '' }}</div>
                </td>
                <td style="font-family:'Syne',sans-serif;font-weight:700;color:var(--accent)">
                    {{ number_format($sale->total, 2) }} MAD
                </td>
                <td><span class="badge-{{ $sale->status }}">{{ ucfirst($sale->status) }}</span></td>
                <td style="color:var(--accent3);font-size:12px">{{ $sale->invoice->invoice_number ?? '—' }}</td>
                <td style="color:var(--text-muted)">{{ $sale->created_at->format('M d, Y') }}</td>
                <td>
                    <a href="{{ route('employee.sales.show', $sale) }}" class="btn-crm-edit">
                        <i class="fas fa-eye"></i> View
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;color:var(--text-muted);padding:40px">
                    No sales yet. <a href="{{ route('employee.sales.create') }}" style="color:var(--accent)">Create one!</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection