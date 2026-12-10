<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; color: #1a1a2e; padding: 40px; }
        .invoice-container { max-width: 800px; margin: 0 auto; background: #fff; padding: 40px; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 40px; padding-bottom: 20px; border-bottom: 1px solid #eee; }
        .header h1 { font-size: 28px; margin-bottom: 5px; color: #1a1a2e; }
        .header .logo { font-size: 28px; font-weight: bold; color: #38f9d7; text-align: right; }
        
        .client-info { margin-bottom: 40px; }
        .label { font-size: 11px; letter-spacing: 1px; text-transform: uppercase; color: #888; margin-bottom: 8px; font-weight: bold; }
        .client-info div { margin-bottom: 4px; font-size: 14px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { font-size: 11px; letter-spacing: 1px; text-transform: uppercase; color: #888; padding: 10px 14px; border-bottom: 2px solid #eee; text-align: left; font-weight: bold; }
        td { padding: 12px 14px; border-bottom: 1px solid #f0f0f0; font-size: 14px; }
        .text-right { text-align: right; }
        tfoot td { border-bottom: none; padding-top: 20px; }
        .total-row { font-size: 22px; font-weight: bold; color: #38f9d7; }
        
        .notes { margin-top: 40px; padding: 20px; background: #f9f9fq; border-radius: 8px; }
        
        @media print {
            body { padding: 0; background: #fff; }
            .invoice-container { padding: 0; box-shadow: none; border: none; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: right; margin-bottom: 20px; max-width: 800px; margin: 0 auto 20px;">
        <button onclick="window.print()" style="background: #38f9d7; color: #0a0a0f; border: none; padding: 10px 20px; border-radius: 6px; font-weight: bold; cursor: pointer;">
            Print / Download PDF
        </button>
        <a href="{{ route('client.invoices') }}" style="margin-left: 10px; color: #666; text-decoration: none;">Back to Invoices</a>
    </div>

    <div class="invoice-container">
        <div class="header">
            <div>
                <h1>{{ $invoice->invoice_number }}</h1>
                <div style="color: #666; font-size: 14px;">Issued {{ $invoice->created_at->format('F d, Y') }}</div>
            </div>
            <div class="logo">
                CRM Pro
            </div>
        </div>

        <div class="client-info">
            <div class="label">Billed To</div>
            <div style="font-weight: bold; font-size: 18px; margin-bottom: 8px;">{{ $invoice->sale->client->user->name ?? 'N/A' }}</div>
            <div>{{ $invoice->sale->client->user->email ?? '' }}</div>
            <div>{{ $invoice->sale->client->user->phone ?? '' }}</div>
            @if($invoice->sale->client->company)
                <div>{{ $invoice->sale->client->company }}</div>
            @endif
            @if($invoice->sale->client->adresse && $invoice->sale->client->adresse->ville)
                <div>{{ $invoice->sale->client->adresse->rue }}</div>
                <div>{{ $invoice->sale->client->adresse->ville }}, {{ $invoice->sale->client->adresse->pays }}</div>
            @endif
        </div>

        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Unit Price</th>
                    <th>Qty</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->sale->items as $item)
                <tr>
                    <td>
                        <div style="font-weight: bold; font-size: 15px;">{{ $item->product->name ?? 'N/A' }}</div>
                    </td>
                    <td>{{ number_format($item->unit_price, 2) }} MAD</td>
                    <td>&times; {{ $item->quantity }}</td>
                    <td class="text-right" style="font-weight: bold;">
                        {{ number_format($item->subtotal, 2) }} MAD
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-right label" style="padding-top: 30px;">Total Amount</td>
                    <td class="text-right total-row" style="padding-top: 30px;">
                        {{ number_format($invoice->total, 2) }} MAD
                    </td>
                </tr>
            </tfoot>
        </table>

        @if($invoice->sale->notes)
        <div class="notes">
            <div class="label">Notes</div>
            <p style="font-size: 14px; color: #555;">{{ $invoice->sale->notes }}</p>
        </div>
        @endif
    </div>

    <script>
        // Automatically open the print dialog when the page loads
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        };
    </script>
</body>
</html>
