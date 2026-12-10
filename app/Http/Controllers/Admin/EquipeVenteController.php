<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EquipeVente;
use App\Models\User;
use Illuminate\Http\Request;

class EquipeVenteController extends Controller
{
    public function index()
    {
        $equipes = EquipeVente::with(['manager', 'membres.user'])->latest()->get();
        return view('admin.equipes.index', compact('equipes'));
    }

    public function create()
    {
        $managers = User::whereHas('roles', fn($q) => $q->whereIn('name', ['admin', 'employee']))->get();
        return view('admin.equipes.create', compact('managers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'        => 'required|string|max:255',
            'manager_id' => 'required|exists:users,id',
        ]);

        EquipeVente::create($request->only('nom', 'manager_id'));

        return redirect()->route('admin.equipes.index')
            ->with('success', 'Sales team created successfully!');
    }

    public function edit(EquipeVente $equipe)
    {
        $managers = User::whereHas('roles', fn($q) => $q->whereIn('name', ['admin', 'employee']))->get();
        return view('admin.equipes.edit', compact('equipe', 'managers'));
    }

    public function update(Request $request, EquipeVente $equipe)
    {
        $request->validate([
            'nom'        => 'required|string|max:255',
            'manager_id' => 'required|exists:users,id',
        ]);

        $equipe->update($request->only('nom', 'manager_id'));

        return redirect()->route('admin.equipes.index')
            ->with('success', 'Sales team updated successfully!');
    }

    public function destroy(EquipeVente $equipe)
    {
        $equipe->delete();
        return redirect()->route('admin.equipes.index')
            ->with('success', 'Sales team deleted!');
    }
}
