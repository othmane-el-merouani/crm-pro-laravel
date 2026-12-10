<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Devis;
use App\Models\Client;
use Illuminate\Http\Request;

class DevisController extends Controller
{
    public function index()
    {
        $devis = Devis::with('client.user')->latest()->get();
        return view('admin.devis.index', compact('devis'));
    }

    public function create()
    {
        $clients = Client::with('user')->get();
        $numero  = Devis::generateNumero();
        return view('admin.devis.create', compact('clients', 'numero'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'compte_client_id' => 'required|exists:clients,id',
            'date'             => 'required|date',
            'statut'           => 'required|in:brouillon,envoye,accepte,refuse,expire',
            'total'            => 'required|numeric|min:0',
        ]);

        Devis::create([
            'numero'           => Devis::generateNumero(),
            'compte_client_id' => $request->compte_client_id,
            'date'             => $request->date,
            'statut'           => $request->statut,
            'total'            => $request->total,
        ]);

        return redirect()->route('admin.devis.index')
            ->with('success', 'Quote created successfully!');
    }

    public function show(Devis $devis)
    {
        $devis->load('client.user');
        return view('admin.devis.show', compact('devis'));
    }

    public function edit(Devis $devis)
    {
        $clients = Client::with('user')->get();
        return view('admin.devis.edit', compact('devis', 'clients'));
    }

    public function update(Request $request, Devis $devis)
    {
        $request->validate([
            'compte_client_id' => 'required|exists:clients,id',
            'date'             => 'required|date',
            'statut'           => 'required|in:brouillon,envoye,accepte,refuse,expire',
            'total'            => 'required|numeric|min:0',
        ]);

        $devis->update($request->only('compte_client_id', 'date', 'statut', 'total'));

        return redirect()->route('admin.devis.index')
            ->with('success', 'Quote updated successfully!');
    }

    public function destroy(Devis $devis)
    {
        $devis->delete();
        return redirect()->route('admin.devis.index')
            ->with('success', 'Quote deleted!');
    }
}
