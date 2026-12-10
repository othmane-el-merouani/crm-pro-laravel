<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Prospect;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ProspectController extends Controller
{
  public function index()
  {
    $userId = session('user_id');
    $prospects = Prospect::where('created_by', $userId)
      ->orWhereHas('taches', fn($q) => $q->where('owner_id', $userId))
      ->latest()->paginate(15);
    return view('employee.prospects.index', compact('prospects'));
  }

  public function create()
  {
    return view('employee.prospects.create');
  }

  public function store(Request $request)
  {
    $request->validate([
      'nom'       => 'required|string|max:255',
      'prenom'    => 'required|string|max:255',
      'email'     => 'nullable|email',
      'telephone' => 'nullable|string|max:20',
      'source'    => 'nullable|string|max:100',
    ]);

    Prospect::create([
      'nom'        => $request->nom,
      'prenom'     => $request->prenom,
      'email'      => $request->email,
      'telephone'  => $request->telephone,
      'source'     => $request->source,
      'statut'     => 'nouveau',
      'created_by' => session('user_id'),
    ]);

    return redirect()->route('employee.prospects.index')
      ->with('success', 'Prospect added successfully!');
  }

  public function edit(Prospect $prospect)
  {
    Gate::authorize('update', $prospect);
    return view('employee.prospects.edit', compact('prospect'));
  }

  public function update(Request $request, Prospect $prospect)
  {
    Gate::authorize('update', $prospect);
    $prospect->update($request->only(['nom', 'prenom', 'email', 'telephone', 'source', 'statut']));
    return redirect()->route('employee.prospects.index')
      ->with('success', 'Prospect updated!');
  }
}
