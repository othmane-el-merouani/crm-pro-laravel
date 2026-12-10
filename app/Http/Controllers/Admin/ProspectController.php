<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prospect;
use Illuminate\Http\Request;

class ProspectController extends Controller
{
    public function index(Request $request)
    {
        $query = Prospect::latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('prenom', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('telephone', 'like', "%{$search}%")
                    ->orWhere('statut', 'like', "%{$search}%");
            });
        }

        $prospects = $query->paginate(15)->withQueryString();
        return view('admin.prospects.index', compact('prospects'));
    }

    public function create()
    {
        return view('admin.prospects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'       => 'required|string|max:255',
            'prenom'    => 'nullable|string|max:255',
            'societe'   => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'email'     => 'nullable|email|max:255',
            'source'    => 'nullable|string|max:100',
            'statut'    => 'required|in:nouveau,contacte,qualifie,converti,perdu',
        ]);

        Prospect::create($request->all());

        return redirect()->route('admin.prospects.index')
            ->with('success', 'Prospect added successfully!');
    }

    public function show(Prospect $prospect)
    {
        $prospect->load(['opportunites']);
        return view('admin.prospects.show', compact('prospect'));
    }

    public function edit(Prospect $prospect)
    {
        return view('admin.prospects.edit', compact('prospect'));
    }

    public function update(Request $request, Prospect $prospect)
    {
        $request->validate([
            'nom'       => 'required|string|max:255',
            'prenom'    => 'nullable|string|max:255',
            'societe'   => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'email'     => 'nullable|email|max:255',
            'source'    => 'nullable|string|max:100',
            'statut'    => 'required|in:nouveau,contacte,qualifie,converti,perdu',
        ]);

        $prospect->update($request->all());

        return redirect()->route('admin.prospects.index')
            ->with('success', 'Prospect updated successfully!');
    }

    public function destroy(Prospect $prospect)
    {
        $prospect->delete();
        return redirect()->route('admin.prospects.index')
            ->with('success', 'Prospect deleted!');
    }
}
