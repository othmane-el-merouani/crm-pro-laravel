@extends('layouts.admin')
@section('title', 'Support Tickets')
@section('subtitle', 'Tickets linked to opportunities')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span>Support Tickets</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.tickets.create') }}" class="btn-crm-primary">
        <i class="fas fa-plus"></i> Link Ticket
    </a>
@endsection

@section('content')
<div class="crm-card">
    <table class="crm-table">
        <thead>
            <tr>
                <th>Ticket ID</th>
                <th>Opportunity</th>
                <th>Prospect</th>
                <th>Linked On</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tickets as $ticket)
            <tr>
                <td>
                    <span style="font-family:'Syne',sans-serif;font-weight:700;color:var(--accent);font-size:16px">
                        #{{ $ticket->ticket_id }}
                    </span>
                </td>
                <td>
                    <div style="font-weight:500">
                        {{ $ticket->opportunite->titre ?? '—' }}
                    </div>
                </td>
                <td style="color:var(--text-muted)">
                    @if($ticket->opportunite?->prospect)
                        {{ $ticket->opportunite->prospect->nom }}
                        {{ $ticket->opportunite->prospect->prenom }}
                    @else
                        —
                    @endif
                </td>
                <td style="color:var(--text-muted);font-size:13px">
                    {{ $ticket->created_at->format('M d, Y') }}
                </td>
                <td>
                    <form method="POST" action="{{ route('admin.tickets.destroy', $ticket) }}"
                          onsubmit="return confirm('Remove this ticket link?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-crm-danger">
                            <i class="fas fa-unlink"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center;color:var(--text-muted);padding:40px">
                    <i class="fas fa-ticket-alt" style="font-size:32px;opacity:0.3;display:block;margin-bottom:12px"></i>
                    No tickets linked yet.
                    <a href="{{ route('admin.tickets.create') }}" style="color:var(--accent)">Link one!</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection