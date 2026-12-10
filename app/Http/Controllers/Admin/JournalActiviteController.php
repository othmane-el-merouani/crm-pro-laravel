<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JournalActivite;
use Illuminate\Http\Request;

class JournalActiviteController extends Controller
{
    public function index()
    {
        $logs = JournalActivite::with('utilisateur')
            ->latest()
            ->paginate(20);
        return view('admin.journal.index', compact('logs'));
    }

    public function destroy(JournalActivite $journal)
    {
        $journal->delete();
        return back()->with('success', 'Log entry deleted!');
    }

    public function clear()
    {
        JournalActivite::truncate();
        return redirect()->route('admin.journal.index')
            ->with('success', 'Activity log cleared!');
    }
}
