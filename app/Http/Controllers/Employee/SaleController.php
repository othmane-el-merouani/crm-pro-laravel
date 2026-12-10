<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Client;
use App\Models\Product;
use App\Models\Invoice;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index()
    {
        // Employee sees only their own sales
        $sales = Sale::with(['client.user', 'invoice'])
            ->where('user_id', session('user_id'))
            ->latest()->get();
        return view('employee.sales.index', compact('sales'));
    }

    public function create()
    {
        $clients  = Client::with('user')->get();
        $products = Product::with('category')->where('status', 'active')->get();
        return view('employee.sales.create', compact('clients', 'products'));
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

        $total = 0;
        foreach ($request->products as $item) {
            $product = Product::find($item['id']);
            $total  += $product->price * $item['quantity'];
        }

        $sale = Sale::create([
            'client_id' => $request->client_id,
            'user_id'   => session('user_id'),
            'total'     => $total,
            'status'    => $request->status,
            'notes'     => $request->notes,
        ]);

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

        Invoice::create([
            'sale_id'        => $sale->id,
            'invoice_number' => 'INV-' . str_pad($sale->id, 5, '0', STR_PAD_LEFT),
            'total'          => $total,
            'status'         => $request->status === 'completed' ? 'paid' : 'unpaid',
            'due_date'       => now()->addDays(30),
        ]);

        return redirect()->route('employee.sales.index')
            ->with('success', 'Sale created successfully!');
    }

    public function show(Sale $sale)
    {
        // Make sure employee can only view their own sales
        if ($sale->user_id !== session('user_id')) {
            abort(403, 'Access denied.');
        }
        $sale->load(['client.user', 'items.product', 'invoice']);
        return view('employee.sales.show', compact('sale'));
    }
}
