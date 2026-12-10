@extends('layouts.admin')
@section('title', 'Link Support Ticket')
@section('subtitle', 'Connect a ticket to an opportunity')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <a href="{{ route('admin.tickets.index') }}" style="color:var(--text-muted);text-decoration:none">Support Tickets</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span style="color:var(--accent)">New Ticket</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.tickets.index') }}" class="btn-crm-edit">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
<div class="crm-card" style="max-width:500px">
    <form method="POST" action="{{ route('admin.tickets.store') }}">
        @csrf
        <div class="row g-3">

            <div class="col-12">
                <label class="crm-label">Opportunity</label>
                <select name="opportunite_id" class="crm-form-control" required>
                    <option value="">Select opportunity...</option>
                    @foreach($opportunites as $opp)
                    <option value="{{ $opp->id }}" {{ old('opportunite_id') == $opp->id ? 'selected' : '' }}>
                        {{ $opp->titre }}
                        @if($opp->prospect)
                            — {{ $opp->prospect->nom }} {{ $opp->prospect->prenom }}
                        @endif
                    </option>
                    @endforeach
                </select>
                @error('opportunite_id')
                    <div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="crm-label">Ticket ID</label>
                <input type="number" name="ticket_id" class="crm-form-control"
                       placeholder="ex: 1042"
                       min="1"
                       value="{{ old('ticket_id') }}" required>
                <div style="font-size:11px;color:var(--text-muted);margin-top:6px">
                    Enter the ID of the support ticket from your ticketing system
                </div>
                @error('ticket_id')
                    <div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12" style="margin-top:8px">
                <button type="submit" class="btn-crm-primary">
                    <i class="fas fa-link"></i> Link Ticket
                </button>
            </div>
        </div>
    </form>
</div>
@endsection