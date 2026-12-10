<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PipelineVente;
use Illuminate\Http\Request;

class PipelineVenteController extends Controller
{
    public function index()
    {
        $pipelines = PipelineVente::withCount('opportunites')->latest()->get();
        return view('admin.pipelines.index', compact('pipelines'));
    }

    public function create()
    {
        return view('admin.pipelines.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'    => 'required|string|max:255',
            'etapes' => 'required|string',
        ]);

        // Convert comma-separated stages to array
        $etapes = array_map('trim', explode(',', $request->etapes));
        $etapes = array_filter($etapes);

        PipelineVente::create([
            'nom'    => $request->nom,
            'etapes' => array_values($etapes),
        ]);

        return redirect()->route('admin.pipelines.index')
            ->with('success', 'Pipeline created successfully!');
    }

    public function edit(PipelineVente $pipeline)
    {
        return view('admin.pipelines.edit', compact('pipeline'));
    }

    public function update(Request $request, PipelineVente $pipeline)
    {
        $request->validate([
            'nom'    => 'required|string|max:255',
            'etapes' => 'required|string',
        ]);

        $etapes = array_map('trim', explode(',', $request->etapes));
        $etapes = array_filter($etapes);

        $pipeline->update([
            'nom'    => $request->nom,
            'etapes' => array_values($etapes),
        ]);

        return redirect()->route('admin.pipelines.index')
            ->with('success', 'Pipeline updated successfully!');
    }

    public function destroy(PipelineVente $pipeline)
    {
        $pipeline->delete();
        return redirect()->route('admin.pipelines.index')
            ->with('success', 'Pipeline deleted!');
    }
}
