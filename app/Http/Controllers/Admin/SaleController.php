<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Client;
use App\Models\Product;
use App\Models\Invoice;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::with(['client.user', 'employee', 'invoice'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('client.user', function ($q2) use ($search) {
                    $q2->where('name', 'like', "%{$search}%");
                })->orWhere('status', 'like', "%{$search}%");
            });
        }

        $sales = $query->paginate(15)->withQueryString();
        return view('admin.sales.index', compact('sales'));
    }

    public function create()
    {
        $clients  = Client::with('user')->get();
        $products = Product::with('category')->where('status', 'active')->get();
        return view('admin.sales.create', compact('clients', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id'           => 'required|exists:clients,id',
            'status'              => 'required|in:pending,completed,cancelled',
            'notes'               => 'nullable|string',
            'products'            => 'required|array|min:1',
            'products.*.id'       => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
        ]);

        // Calculate total
        $total = 0;
        foreach ($request->products as $item) {
            $product = Product::find($item['id']);
            $total  += $product->price * $item['quantity'];
        }

        // Create the sale
        $sale = Sale::create([
            'client_id' => $request->client_id,
            'user_id'   => session('user_id'), // logged-in employee/admin
            'total'     => $total,
            'status'    => $request->status,
            'notes'     => $request->notes,
        ]);

        // Create sale items
        foreach ($request->products as $item) {
            $product = Product::find($item['id']);
            SaleItem::create([
                'sale_id'    => $sale->id,
                'product_id' => $product->id,
                'quantity'   => $item['quantity'],
                'unit_price' => $product->price,
                'subtotal'   => $product->price * $item['quantity'],
            ]);
        }

        // Auto-generate invoice
        $invoice = Invoice::create([
            'sale_id'        => $sale->id,
            'invoice_number' => 'INV-' . str_pad($sale->id, 5, '0', STR_PAD_LEFT),
            'total'          => $total,
            'status'         => $request->status === 'completed' ? 'paid' : 'unpaid',
            'due_date'       => now()->addDays(30),
        ]);

        return redirect()->route('admin.sales.index')
            ->with('success', 'Sale created and invoice generated!');
    }

    public function show(Sale $sale)
    {
        $sale->load(['client.user', 'employee', 'items.product', 'invoice']);
        return view('admin.sales.show', compact('sale'));
    }

    public function destroy(Sale $sale)
    {
        $sale->delete();
        return redirect()->route('admin.sales.index')
            ->with('success', 'Sale deleted successfully!');
    }

    public function export()
    {
        $sales = Sale::with(['client.user', 'employee', 'invoice'])->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="sales_' . now()->format('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($sales) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Client', 'Employee', 'Total (MAD)', 'Status', 'Invoice', 'Date']);
            foreach ($sales as $sale) {
                fputcsv($file, [
                    $sale->id,
                    $sale->client->user->name ?? '',
                    $sale->employee->name ?? '',
                    $sale->total,
                    $sale->status,
                    $sale->invoice->invoice_number ?? '',
                    $sale->created_at->format('Y-m-d'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
