<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TacheCRM;
use App\Models\User;
use Illuminate\Http\Request;

class TacheCRMController extends Controller
{
    public function index(Request $request)
    {
        $viewType = $request->get('view', 'list');
        $taches = TacheCRM::with('owner')->latest()->paginate(15);
        $allTaches = TacheCRM::with('owner')->get();
        return view('admin.taches.index', compact('taches', 'allTaches', 'viewType'));
    }

    public function create()
    {
        $owners = User::whereHas('roles', fn($q) => $q->whereIn('name', ['admin', 'employee']))->get();
        $types  = [
            'App\\Models\\Prospect'    => 'Prospect',
            'App\\Models\\Opportunite' => 'Opportunity',
            'App\\Models\\Client'      => 'Client',
        ];
        return view('admin.taches.create', compact('owners', 'types'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'owner_id'      => 'required|exists:users,id',
            'titre'         => 'required|string|max:255',
            'description'   => 'nullable|string',
            'date_echeance' => 'nullable|date',
            'priorite'      => 'required|in:basse,normale,haute,urgente',
            'statut'        => 'required|in:a_faire,en_cours,terminee,annulee',
            'objet_type'    => 'nullable|string',
            'objet_id'      => 'nullable|integer',
        ]);

        TacheCRM::create($request->all());

        return redirect()->route('admin.taches.index')
            ->with('success', 'Task created successfully!');
    }

    public function edit(TacheCRM $tache)
    {
        $owners = User::whereHas('roles', fn($q) => $q->whereIn('name', ['admin', 'employee']))->get();
        $types  = [
            'App\\Models\\Prospect'    => 'Prospect',
            'App\\Models\\Opportunite' => 'Opportunity',
            'App\\Models\\Client'      => 'Client',
        ];
        return view('admin.taches.edit', compact('tache', 'owners', 'types'));
    }

    public function update(Request $request, TacheCRM $tache)
    {
        $request->validate([
            'owner_id'      => 'required|exists:users,id',
            'titre'         => 'required|string|max:255',
            'description'   => 'nullable|string',
            'date_echeance' => 'nullable|date',
            'priorite'      => 'required|in:basse,normale,haute,urgente',
            'statut'        => 'required|in:a_faire,en_cours,terminee,annulee',
            'objet_type'    => 'nullable|string',
            'objet_id'      => 'nullable|integer',
        ]);

        $tache->update($request->all());

        return redirect()->route('admin.taches.index')
            ->with('success', 'Task updated successfully!');
    }

    public function destroy(TacheCRM $tache)
    {
        $tache->delete();
        return redirect()->route('admin.taches.index')
            ->with('success', 'Task deleted!');
    }
}
