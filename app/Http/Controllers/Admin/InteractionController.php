<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Interaction;
use App\Models\Prospect;
use App\Models\Opportunite;
use Illuminate\Http\Request;

class InteractionController extends Controller
{
    public function index()
    {
        $interactions = Interaction::with('createdBy')->latest('date_heure')->get();
        return view('admin.interactions.index', compact('interactions'));
    }

    public function create()
    {
        $prospects    = Prospect::orderBy('nom')->get();
        $opportunites = Opportunite::orderBy('titre')->get();
        return view('admin.interactions.create', compact('prospects', 'opportunites'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'objet_type' => 'required|string',
            'objet_id'   => 'required|integer',
            'type'       => 'required|in:appel,email,reunion,note',
            'date_heure' => 'required|date',
            'resume'     => 'required|string',
        ]);

        Interaction::create([
            'objet_type' => $request->objet_type,
            'objet_id'   => $request->objet_id,
            'type'       => $request->type,
            'date_heure' => $request->date_heure,
            'resume'     => $request->resume,
            'created_by' => session('user_id'),
        ]);

        return redirect()->route('admin.interactions.index')
            ->with('success', 'Interaction logged successfully!');
    }

    public function destroy(Interaction $interaction)
    {
        $interaction->delete();
        return redirect()->route('admin.interactions.index')
            ->with('success', 'Interaction deleted!');
    }
}
