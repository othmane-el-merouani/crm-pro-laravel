<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Sale;
use App\Models\Invoice;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    private function getClient()
    {
        return Client::where('user_id', session('user_id'))->first();
    }

    public function dashboard()
    {
        $client        = $this->getClient();
        $totalPurchases = Sale::where('client_id', $client->id)->count();
        $totalSpent     = Sale::where('client_id', $client->id)->where('status', 'completed')->sum('total');
        $pendingInvoices = Invoice::whereHas('sale', fn($q) => $q->where('client_id', $client->id))
            ->where('status', 'unpaid')->count();
        $recentSales    = Sale::with(['items.product', 'invoice'])
            ->where('client_id', $client->id)
            ->latest()->take(5)->get();

        return view('client.dashboard', compact(
            'client',
            'totalPurchases',
            'totalSpent',
            'pendingInvoices',
            'recentSales'
        ));
    }

    public function purchases()
    {
        $client = $this->getClient();
        $sales  = Sale::with(['items.product', 'invoice'])
            ->where('client_id', $client->id)
            ->latest()->get();
        return view('client.purchases', compact('sales'));
    }

    public function invoices()
    {
        $client   = $this->getClient();
        $invoices = Invoice::with('sale')
            ->whereHas('sale', fn($q) => $q->where('client_id', $client->id))
            ->latest()->get();
        return view('client.invoices', compact('invoices'));
    }

    public function printInvoice(Invoice $invoice)
    {
        $client = $this->getClient();
        
        // Ensure the invoice belongs to this client
        if ($invoice->sale->client_id !== $client->id) {
            abort(403, 'Unauthorized action.');
        }

        $invoice->load(['sale.client.user', 'sale.client.adresse', 'sale.items.product']);
        return view('client.print-invoice', compact('invoice'));
    }

    public function profile()
    {
        $client = $this->getClient();
        return view('client.profile', compact('client'));
    }

    public function editProfile()
    {
        $client = $this->getClient();
        return view('client.edit-profile', compact('client'));
    }

    public function updateProfile(Request $request)
    {
        $client = $this->getClient();

        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:users,email,' . $client->user_id,
            'phone'   => 'nullable|string|max:20',
            'company' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'city'    => 'nullable|string|max:255',
        ]);

        $client->user->update([
            'name'  => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        $client->update([
            'company' => $request->company,
        ]);

        if ($client->adresse) {
            $client->adresse->update([
                'rue'   => $request->address,
                'ville' => $request->city,
            ]);
        }

        // Update session name in case it changed
        session(['user_name' => $request->name]);

        return redirect()->route('client.profile')
            ->with('success', 'Profile updated successfully!');
    }
}
