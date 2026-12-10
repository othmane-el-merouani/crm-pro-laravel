@extends('layouts.employee')
@section('title', 'Dashboard')
@section('subtitle', 'Your performance overview')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-shopping-cart"></i></div>
            <div class="stat-value">{{ $mySales }}</div>
            <div class="stat-label">My Total Sales</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon teal"><i class="fas fa-dollar-sign"></i></div>
            <div class="stat-value">{{ number_format($myRevenue, 0) }}</div>
            <div class="stat-label">My Revenue (MAD)</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon purple"><i class="fas fa-user-tie"></i></div>
            <div class="stat-value">{{ $myClients }}</div>
            <div class="stat-label">Total Clients</div>
        </div>
    </div>
</div>

<div class="crm-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin:0">My Recent Sales</h6>
        <a href="{{ route('employee.sales.create') }}" class="btn-crm-primary">
            <i class="fas fa-plus"></i> New Sale
        </a>
    </div>
    <table class="crm-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Client</th>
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
                <td>{{ $sale->client->user->name ?? 'N/A' }}</td>
                <td style="font-weight:700;color:var(--accent)">{{ number_format($sale->total, 2) }} MAD</td>
                <td><span class="badge-{{ $sale->status }}">{{ ucfirst($sale->status) }}</span></td>
                <td style="color:var(--accent3);font-size:12px">{{ $sale->invoice->invoice_number ?? '—' }}</td>
                <td style="color:var(--text-muted)">{{ $sale->created_at->format('M d, Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center;color:var(--text-muted);padding:30px">
                    No sales yet. <a href="{{ route('employee.sales.create') }}" style="color:var(--accent)">Create your first sale!</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection