@extends('layouts.client')
@section('title', 'My Invoices')
@section('subtitle', 'Your billing history')

@section('content')
<div class="crm-card">
    <table class="crm-table">
        <thead>
            <tr>
                <th>Invoice #</th>
                <th>Total</th>
                <th>Status</th>
                <th>Due Date</th>
                <th>Date</th>
                <th style="text-align:right">Actions</th>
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
                <td style="font-family:'Syne',sans-serif;font-weight:700">
                    {{ number_format($invoice->total, 2) }}
                    <span style="color:var(--text-muted);font-size:11px">MAD</span>
                </td>
                <td><span class="badge-{{ $invoice->status }}">{{ ucfirst($invoice->status) }}</span></td>
                <td style="color:var(--text-muted)">
                    {{ $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('M d, Y') : '—' }}
                </td>
                <td style="color:var(--text-muted)">{{ $invoice->created_at->format('M d, Y') }}</td>
                <td style="text-align:right">
                    <a href="{{ route('client.invoices.print', $invoice) }}" target="_blank" class="btn-crm-primary" style="padding: 6px 12px; font-size: 11px;">
                        <i class="fas fa-print"></i> PDF/Print
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center;color:var(--text-muted);padding:40px">
                    <i class="fas fa-file-invoice" style="font-size:32px;opacity:0.3;display:block;margin-bottom:12px"></i>
                    No invoices yet.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection