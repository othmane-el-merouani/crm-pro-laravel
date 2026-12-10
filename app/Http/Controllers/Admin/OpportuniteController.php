<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Opportunite;
use App\Models\Prospect;
use App\Models\PipelineVente;
use App\Models\User;
use Illuminate\Http\Request;

class OpportuniteController extends Controller
{
    public function index(Request $request)
    {
        $pipelines = PipelineVente::all();
        $currentPipelineId = $request->get('pipeline_id', $pipelines->first()->id ?? null);
        $currentPipeline = $pipelines->firstWhere('id', $currentPipelineId);

        $opportunites = Opportunite::with(['prospect', 'pipeline', 'owner'])
            ->when($currentPipelineId, fn($q) => $q->where('pipeline_vente_id', $currentPipelineId))
            ->latest()
            ->get();

        return view('admin.opportunites.index', compact('opportunites', 'pipelines', 'currentPipeline'));
    }

    public function updateStage(Request $request, Opportunite $opportunite)
    {
        $request->validate(['etape' => 'required|string']);
        $opportunite->update(['etape' => $request->etape]);
        return response()->json(['success' => true]);
    }

    public function create()
    {
        $prospects = Prospect::orderBy('nom')->get();
        $pipelines = PipelineVente::all();
        $owners    = User::whereHas('roles', fn($q) => $q->whereIn('name', ['admin', 'employee']))->get();
        return view('admin.opportunites.create', compact('prospects', 'pipelines', 'owners'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'prospect_id'        => 'required|exists:prospects,id',
            'pipeline_vente_id'  => 'nullable|exists:pipeline_ventes,id',
            'owner_id'           => 'required|exists:users,id',
            'titre'              => 'required|string|max:255',
            'valeur_estimee'     => 'required|numeric|min:0',
            'probabilite'        => 'required|integer|min:0|max:100',
            'etape'              => 'nullable|string|max:100',
            'date_cloture_prevue' => 'nullable|date',
        ]);

        Opportunite::create($request->all());

        return redirect()->route('admin.opportunites.index')
            ->with('success', 'Opportunity created successfully!');
    }

    public function show(Opportunite $opportunite)
    {
        $opportunite->load(['prospect', 'pipeline', 'owner']);
        return view('admin.opportunites.show', compact('opportunite'));
    }

    public function edit(Opportunite $opportunite)
    {
        $prospects = Prospect::orderBy('nom')->get();
        $pipelines = PipelineVente::all();
        $owners    = User::whereHas('roles', fn($q) => $q->whereIn('name', ['admin', 'employee']))->get();
        return view('admin.opportunites.edit', compact('opportunite', 'prospects', 'pipelines', 'owners'));
    }

    public function update(Request $request, Opportunite $opportunite)
    {
        $request->validate([
            'prospect_id'        => 'required|exists:prospects,id',
            'pipeline_vente_id'  => 'nullable|exists:pipeline_ventes,id',
            'owner_id'           => 'required|exists:users,id',
            'titre'              => 'required|string|max:255',
            'valeur_estimee'     => 'required|numeric|min:0',
            'probabilite'        => 'required|integer|min:0|max:100',
            'etape'              => 'nullable|string|max:100',
            'date_cloture_prevue' => 'nullable|date',
        ]);

        $opportunite->update($request->all());

        return redirect()->route('admin.opportunites.index')
            ->with('success', 'Opportunity updated successfully!');
    }

    public function destroy(Opportunite $opportunite)
    {
        $opportunite->delete();
        return redirect()->route('admin.opportunites.index')
            ->with('success', 'Opportunity deleted!');
    }
}
