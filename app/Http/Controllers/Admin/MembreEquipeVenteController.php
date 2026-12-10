<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembreEquipeVente;
use App\Models\EquipeVente;
use App\Models\User;
use Illuminate\Http\Request;

class MembreEquipeVenteController extends Controller
{
    public function index(EquipeVente $equipe)
    {
        $equipe->load(['membres.user', 'manager']);
        $available = User::whereHas('roles', fn($q) => $q->whereIn('name', ['admin', 'employee']))
            ->whereNotIn('id', $equipe->membres->pluck('utilisateur_id'))
            ->get();
        return view('admin.membres.index', compact('equipe', 'available'));
    }

    public function store(Request $request, EquipeVente $equipe)
    {
        $request->validate([
            'utilisateur_id' => 'required|exists:users,id',
            'role'           => 'required|string|max:100',
        ]);

        // Avoid duplicate
        $exists = MembreEquipeVente::where('equipe_vente_id', $equipe->id)
            ->where('utilisateur_id', $request->utilisateur_id)
            ->exists();
        if ($exists) {
            return redirect()->route('admin.equipes.membres.index', $equipe)
                ->with('error', 'This user is already a member of this team!');
        }

        MembreEquipeVente::create([
            'equipe_vente_id' => $equipe->id,
            'utilisateur_id'  => $request->utilisateur_id,
            'role'            => $request->role,
        ]);

        return redirect()->route('admin.equipes.membres.index', $equipe)
            ->with('success', 'Member added successfully!');
    }

    public function destroy(EquipeVente $equipe, MembreEquipeVente $membre)
    {
        $membre->delete();
        return redirect()->route('admin.equipes.membres.index', $equipe)
            ->with('success', 'Member removed!');
    }
}
