<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commentaire;
use App\Models\Prospect;
use App\Models\Opportunite;
use Illuminate\Http\Request;

class CommentaireController extends Controller
{
    public function index()
    {
        $commentaires = Commentaire::with('utilisateur')->latest()->get();
        return view('admin.commentaires.index', compact('commentaires'));
    }

    public function create()
    {
        $prospects    = Prospect::orderBy('nom')->get();
        $opportunites = Opportunite::orderBy('titre')->get();
        return view('admin.commentaires.create', compact('prospects', 'opportunites'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'objet_type' => 'required|string',
            'objet_id'   => 'required|integer',
            'contenu'    => 'required|string',
        ]);

        Commentaire::create([
            'utilisateur_id' => session('user_id'),
            'objet_type'     => $request->objet_type,
            'objet_id'       => $request->objet_id,
            'contenu'        => $request->contenu,
        ]);

        return redirect()->route('admin.commentaires.index')
            ->with('success', 'Comment added successfully!');
    }

    public function destroy(Commentaire $commentaire)
    {
        $commentaire->delete();
        return redirect()->route('admin.commentaires.index')
            ->with('success', 'Comment deleted!');
    }
}
