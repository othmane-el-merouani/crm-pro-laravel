<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TicketSupportLie;
use App\Models\Opportunite;
use Illuminate\Http\Request;

class TicketSupportLieController extends Controller
{
    public function index()
    {
        $tickets = TicketSupportLie::with('opportunite.prospect')
            ->latest()
            ->get();
        return view('admin.tickets.index', compact('tickets'));
    }

    public function create()
    {
        $opportunites = Opportunite::with('prospect')->orderBy('titre')->get();
        return view('admin.tickets.create', compact('opportunites'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'opportunite_id' => 'required|exists:opportunites,id',
            'ticket_id'      => 'required|integer|min:1',
        ]);

        // Check duplicate
        $exists = TicketSupportLie::where('opportunite_id', $request->opportunite_id)
            ->where('ticket_id', $request->ticket_id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'This ticket is already linked to this opportunity!');
        }

        TicketSupportLie::create($request->only('opportunite_id', 'ticket_id'));

        return redirect()->route('admin.tickets.index')
            ->with('success', 'Ticket linked successfully!');
    }

    public function destroy(TicketSupportLie $ticket)
    {
        $ticket->delete();
        return redirect()->route('admin.tickets.index')
            ->with('success', 'Ticket link removed!');
    }
}
