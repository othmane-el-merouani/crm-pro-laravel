@extends('layouts.admin')
@section('title', $invoice->invoice_number)
@section('subtitle', 'Invoice details')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <a href="{{ route('admin.invoices.index') }}" style="color:var(--text-muted);text-decoration:none">Invoices</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span style="color:var(--accent)">{{ $invoice->invoice_number }}</span>
@endsection

@section('topbar-actions')
    <div style="display:flex;gap:8px;align-items:center">
        <a href="{{ route('admin.invoices.index') }}" class="btn-crm-edit">
            <i class="fas fa-arrow-left"></i> Back
        </a>
        <span style="color:var(--text-muted);font-size:13px">
            <i class="fas fa-file-invoice me-1"></i>{{ $invoice->invoice_number }}
        </span>
        <span class="badge-{{ $invoice->status }}" style="margin-left:4px">
            {{ ucfirst($invoice->status) }}
        </span>

        <button onclick="printInvoice()" class="btn-crm-primary" style="margin-left:8px;font-size:12px;padding:6px 14px">
            <i class="fas fa-print"></i> Print
        </button>

    </div>
@endsection

@section('content')
<div class="row g-4">

    {{-- Invoice Info --}}
    <div class="col-md-4">
        <div class="crm-card">
            <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:20px">Invoice Info</h6>

            <div style="margin-bottom:14px">
                <div class="crm-label">Invoice Number</div>
                <div style="color:var(--accent);font-family:'Syne',sans-serif;font-weight:700;font-size:18px">
                    {{ $invoice->invoice_number }}
                </div>
            </div>

            <div style="margin-bottom:14px">
                <div class="crm-label">Client</div>
                <div style="font-weight:500">{{ $invoice->sale->client->user->name ?? 'N/A' }}</div>
                <div style="font-size:12px;color:var(--text-muted)">{{ $invoice->sale->client->user->email ?? '' }}</div>
                <div style="font-size:12px;color:var(--text-muted)">{{ $invoice->sale->client->company ?? '' }}</div>
            </div>

            <div style="margin-bottom:14px">
                <div class="crm-label">Employee</div>
                <div>{{ $invoice->sale->employee->name ?? 'N/A' }}</div>
            </div>

            <div style="margin-bottom:14px">
                <div class="crm-label">Due Date</div>
                <div>{{ $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('M d, Y') : '—' }}</div>
            </div>

            <div style="margin-bottom:20px">
                <div class="crm-label">Current Status</div>
                <span class="badge-{{ $invoice->status }}">{{ ucfirst($invoice->status) }}</span>
            </div>

            <hr style="border-color:var(--border);margin-bottom:20px">

            {{-- Update Status --}}
            <div class="crm-label" style="margin-bottom:10px">Update Status</div>
            <form method="POST" action="{{ route('admin.invoices.status', $invoice) }}">
                @csrf @method('PATCH')
                <div style="display:flex;gap:8px">
                    <select name="status" class="crm-form-control">
                        <option value="unpaid"    {{ $invoice->status === 'unpaid'    ? 'selected' : '' }}>Unpaid</option>
                        <option value="paid"      {{ $invoice->status === 'paid'      ? 'selected' : '' }}>Paid</option>
                        <option value="cancelled" {{ $invoice->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    <button type="submit" class="btn-crm-primary" style="white-space:nowrap">
                        <i class="fas fa-save"></i>
                    </button>
                </div>
            </form>

            <hr style="border-color:var(--border);margin:20px 0">

            <div style="font-size:13px;color:var(--text-muted);margin-bottom:4px">TOTAL AMOUNT</div>
            <div style="font-family:'Syne',sans-serif;font-size:24px;font-weight:700;color:var(--text-primary)">
                {{ number_format($invoice->total, 2) }}
                <span style="font-size:14px;color:var(--text-muted);font-weight:400">MAD</span>
            </div>
        </div>
    </div>

    {{-- Invoice Items --}}
    <div class="col-md-8">
        <div class="crm-card">
            {{-- Header --}}
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:24px;padding-bottom:20px;border-bottom:1px solid var(--border)">
                <div>
                    <div style="font-family:'Syne',sans-serif;font-size:24px;font-weight:800">
                        {{ $invoice->invoice_number }}
                    </div>
                    <div style="color:var(--text-muted);font-size:13px;margin-top:4px">
                        Issued {{ $invoice->created_at->format('F d, Y') }}
                    </div>
                </div>
                <div style="text-align:right">
                    <div style="font-size:28px">📊</div>
                    <div style="font-family:'Syne',sans-serif;font-weight:800;color:var(--accent)">CRM Pro</div>
                </div>
            </div>

            {{-- Bill To --}}
            <div style="margin-bottom:24px">
                <div class="crm-label">Bill To</div>
                <div style="font-weight:600;font-size:16px">{{ $invoice->sale->client->user->name ?? 'N/A' }}</div>
                <div style="color:var(--text-muted)">{{ $invoice->sale->client->user->email ?? '' }}</div>
                <div style="color:var(--text-muted)">{{ $invoice->sale->client->user->phone ?? '' }}</div>
                @if($invoice->sale->client->company)
                <div style="color:var(--text-muted)">{{ $invoice->sale->client->company }}</div>
                @endif
                @if($invoice->sale->client->city)
                <div style="color:var(--text-muted)">{{ $invoice->sale->client->city }}</div>
                @endif
            </div>

            {{-- Items Table --}}
            <table class="crm-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Unit Price</th>
                        <th>Qty</th>
                        <th style="text-align:right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->sale->items as $item)
                    <tr>
                        <td>
                            <div style="font-weight:500">{{ $item->product->name ?? 'N/A' }}</div>
                            <div style="font-size:12px;color:var(--text-muted)">
                                {{ $item->product->category->name ?? '' }}
                            </div>
                        </td>
                        <td>{{ number_format($item->unit_price, 2) }} MAD</td>
                        <td>× {{ $item->quantity }}</td>
                        <td style="text-align:right;font-weight:600">
                            {{ number_format($item->subtotal, 2) }} MAD
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="text-align:right;padding:16px;color:var(--text-muted)">
                            TOTAL
                        </td>
                        <td style="text-align:right;padding:16px">
                            <span style="font-family:'Syne',sans-serif;font-size:22px;font-weight:800;color:var(--accent)">
                                {{ number_format($invoice->total, 2) }} MAD
                            </span>
                        </td>
                    </tr>
                </tfoot>
            </table>

            @if($invoice->sale->notes)
            <div style="margin-top:20px;padding:16px;background:var(--bg-hover);border-radius:10px">
                <div class="crm-label">Notes</div>
                <div style="color:var(--text-muted)">{{ $invoice->sale->notes }}</div>
            </div>
            @endif
        </div>
    </div>

</div>

@push('scripts')
<script>
function printInvoice() {
    const printContent = document.querySelector('.col-md-8 .crm-card').innerHTML;
    const win = window.open('', '_blank');
    win.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>{{ $invoice->invoice_number }}</title>
            <style>
                * { box-sizing: border-box; margin: 0; padding: 0; }
                body { font-family: Arial, sans-serif; color: #1a1a2e; padding: 40px; }
                table { width: 100%; border-collapse: collapse; margin-top: 16px; }
                th { font-size: 11px; letter-spacing: 1px; text-transform: uppercase;
                     color: #888; padding: 10px 14px; border-bottom: 2px solid #eee;
                     text-align: left; font-weight: 500; }
                td { padding: 12px 14px; border-bottom: 1px solid #f0f0f0; font-size: 14px; }
                tfoot td { border-bottom: none; padding-top: 16px; }
                .crm-label { font-size: 11px; letter-spacing: 1px; text-transform: uppercase;
                              color: #888; margin-bottom: 4px; }
                .badge-paid      { background: #d4f7e7; color: #16a34a; padding: 3px 10px; border-radius: 20px; font-size: 12px; }
                .badge-unpaid    { background: #fef3c7; color: #d97706; padding: 3px 10px; border-radius: 20px; font-size: 12px; }
                .badge-cancelled { background: #fee2e2; color: #dc2626; padding: 3px 10px; border-radius: 20px; font-size: 12px; }
                @media print {
                    body { padding: 20px; }
                }
            </style>
        </head>
        <body>${printContent}</body>
        </html>
    `);
    win.document.close();
    win.focus();
    setTimeout(() => { win.print(); win.close(); }, 500);
}
</script>
@endpush
@endsection