<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Parametre;
use Illuminate\Http\Request;

class ParametreController extends Controller
{
    public function index()
    {
        $parametres = Parametre::orderBy('groupe')->orderBy('cle')->get()->groupBy('groupe');
        return view('admin.parametres.index', compact('parametres'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'parametres'       => 'required|array',
            'parametres.*.cle' => 'required|string',
        ]);

        foreach ($request->parametres as $item) {
            Parametre::set($item['cle'], $item['valeur'] ?? null);
        }

        return redirect()->route('admin.parametres.index')
            ->with('success', 'Settings saved successfully!');
    }

    public function create()
    {
        return view('admin.parametres.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'cle'         => 'required|string|unique:parametres,cle',
            'valeur'      => 'nullable|string',
            'groupe'      => 'required|string',
            'description' => 'nullable|string',
        ]);

        Parametre::create($request->only('cle', 'valeur', 'groupe', 'description'));

        return redirect()->route('admin.parametres.index')
            ->with('success', 'Setting added successfully!');
    }

    public function destroy(Parametre $parametre)
    {
        $parametre->delete();
        return redirect()->route('admin.parametres.index')
            ->with('success', 'Setting deleted!');
    }
}
