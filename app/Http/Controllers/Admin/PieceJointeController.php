<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PieceJointe;
use App\Models\Prospect;
use App\Models\Opportunite;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class PieceJointeController extends Controller
{
    public function index()
    {
        $pieces = PieceJointe::with('uploadedBy')->latest()->get();
        return view('admin.pieces.index', compact('pieces'));
    }

    public function create()
    {
        $prospects    = Prospect::orderBy('nom')->get();
        $opportunites = Opportunite::orderBy('titre')->get();
        $clients      = Client::with('user')->get();
        return view('admin.pieces.create', compact('prospects', 'opportunites', 'clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'objet_type' => 'required|string',
            'objet_id'   => 'required|integer',
            'fichier'    => 'required|file|max:10240', // max 10MB
        ]);

        $file    = $request->file('fichier');
        $chemin  = $file->store('pieces_jointes', 'public');

        PieceJointe::create([
            'objet_type'  => $request->objet_type,
            'objet_id'    => $request->objet_id,
            'nom_fichier' => $file->getClientOriginalName(),
            'chemin'      => $chemin,
            'mime'        => $file->getMimeType(),
            'taille'      => $file->getSize(),
            'uploaded_by' => session('user_id'),
        ]);

        return redirect()->route('admin.pieces.index')
            ->with('success', 'File uploaded successfully!');
    }

    public function download(PieceJointe $piece)
    {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('public');
        return $disk->download($piece->chemin, $piece->nom_fichier);
    }

    public function destroy(PieceJointe $piece)
    {
        Storage::disk('public')->delete($piece->chemin);
        $piece->delete();
        return redirect()->route('admin.pieces.index')
            ->with('success', 'File deleted!');
    }
}
