<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Opportunite;
use App\Models\PipelineVente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class OpportuniteController extends Controller
{
    public function index(Request $request)
    {
        $pipelines = PipelineVente::all();
        $currentPipelineId = $request->get('pipeline_id', $pipelines->first()->id ?? null);
        $currentPipeline = $pipelines->firstWhere('id', $currentPipelineId);

        $userId = session('user_id');
        $opportunites = Opportunite::where(function($query) use ($userId) {
                $query->where('owner_id', $userId)
                      ->orWhereHas('taches', fn($q) => $q->where('owner_id', $userId));
            })
            ->when($currentPipelineId, fn($q) => $q->where('pipeline_vente_id', $currentPipelineId))
            ->with(['prospect', 'pipeline', 'owner'])
            ->latest()
            ->get();

        return view('employee.opportunites.index', compact('opportunites', 'pipelines', 'currentPipeline'));
    }

    public function updateStage(Request $request, Opportunite $opportunite)
    {
        Gate::authorize('update', $opportunite);
        
        $request->validate(['etape' => 'required|string']);
        $opportunite->update(['etape' => $request->etape]);
        
        return response()->json(['success' => true]);
    }

    public function create()
    {
        $userId = session('user_id');
        $prospects = \App\Models\Prospect::where('created_by', $userId)
            ->orWhereHas('taches', fn($q) => $q->where('owner_id', $userId))
            ->orderBy('nom')->get();
        $pipelines = PipelineVente::all();
        return view('employee.opportunites.create', compact('prospects', 'pipelines'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'prospect_id'        => 'required|exists:prospects,id',
            'pipeline_vente_id'  => 'nullable|exists:pipeline_ventes,id',
            'titre'              => 'required|string|max:255',
            'valeur_estimee'     => 'required|numeric|min:0',
            'probabilite'        => 'required|integer|min:0|max:100',
            'etape'              => 'nullable|string|max:100',
            'date_cloture_prevue'=> 'nullable|date',
        ]);

        $data = $request->all();
        $data['owner_id'] = session('user_id');

        Opportunite::create($data);

        return redirect()->route('employee.opportunites.index')
            ->with('success', 'Opportunity created successfully!');
    }

    public function edit(Opportunite $opportunite)
    {
        Gate::authorize('update', $opportunite);
        $userId = session('user_id');
        $prospects = \App\Models\Prospect::where('created_by', $userId)
            ->orWhereHas('taches', fn($q) => $q->where('owner_id', $userId))
            ->orderBy('nom')->get();
        $pipelines = PipelineVente::all();
        return view('employee.opportunites.edit', compact('opportunite', 'prospects', 'pipelines'));
    }

    public function update(Request $request, Opportunite $opportunite)
    {
        Gate::authorize('update', $opportunite);
        
        $request->validate([
            'prospect_id'        => 'required|exists:prospects,id',
            'pipeline_vente_id'  => 'nullable|exists:pipeline_ventes,id',
            'titre'              => 'required|string|max:255',
            'valeur_estimee'     => 'required|numeric|min:0',
            'probabilite'        => 'required|integer|min:0|max:100',
            'etape'              => 'nullable|string|max:100',
            'date_cloture_prevue'=> 'nullable|date',
        ]);

        $opportunite->update($request->all());

        return redirect()->route('employee.opportunites.index')
            ->with('success', 'Opportunity updated successfully!');
    }

    public function destroy(Opportunite $opportunite)
    {
        Gate::authorize('update', $opportunite);
        $opportunite->delete();
        
        return redirect()->route('employee.opportunites.index')
            ->with('success', 'Opportunity deleted!');
    }
}
