<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with(['sale.client.user', 'sale.employee'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhereHas('sale.client.user', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $invoices = $query->paginate(15)->withQueryString();
        return view('admin.invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['sale.client.user', 'sale.employee', 'sale.items.product']);
        return view('admin.invoices.show', compact('invoice'));
    }

    public function updateStatus(Request $request, Invoice $invoice)
    {
        $request->validate([
            'status' => 'required|in:unpaid,paid,cancelled'
        ]);

        $invoice->update(['status' => $request->status]);

        // Also update the sale status to match
        if ($request->status === 'paid') {
            $invoice->sale->update(['status' => 'completed']);
        } elseif ($request->status === 'cancelled') {
            $invoice->sale->update(['status' => 'cancelled']);
        }

        return redirect()->back()->with('success', 'Invoice status updated!');
    }

    public function export()
    {
        $invoices = Invoice::with(['sale.client.user', 'sale.employee'])->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="invoices_' . now()->format('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($invoices) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Invoice #', 'Client', 'Employee', 'Total (MAD)', 'Status', 'Due Date', 'Created']);
            foreach ($invoices as $invoice) {
                fputcsv($file, [
                    $invoice->invoice_number,
                    $invoice->sale->client->user->name ?? '',
                    $invoice->sale->employee->name ?? '',
                    $invoice->total,
                    $invoice->status,
                    $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('Y-m-d') : '',
                    $invoice->created_at->format('Y-m-d'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
