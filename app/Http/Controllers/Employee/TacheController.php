<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\TacheCRM;
use Illuminate\Http\Request;

class TacheController extends Controller
{
  public function index(Request $request)
  {
    $viewType = $request->get('view', 'list');
    $taches = TacheCRM::where('owner_id', session('user_id'))
      ->latest()->paginate(15);
    $allTaches = TacheCRM::where('owner_id', session('user_id'))->get();
    return view('employee.taches.index', compact('taches', 'allTaches', 'viewType'));
  }
}
