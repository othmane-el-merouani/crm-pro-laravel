@extends('layouts.employee')
@section('title', 'My Prospects')
@section('subtitle', 'Manage your prospects')

@section('topbar-actions')
    <a href="{{ route('employee.prospects.create') }}" class="btn-crm-primary">
        <i class="fas fa-plus"></i> Add Prospect
    </a>
@endsection

@section('content')
<div class="crm-card">
    <table class="crm-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Source</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($prospects as $prospect)
            <tr>
                <td style="font-weight:500">{{ $prospect->prenom }} {{ $prospect->nom }}</td>
                <td style="color:var(--text-muted)">{{ $prospect->email ?? '—' }}</td>
                <td>{{ $prospect->telephone ?? '—' }}</td>
                <td>{{ $prospect->source ?? '—' }}</td>
                <td><span class="badge-{{ $prospect->statut === 'converti' ? 'completed' : ($prospect->statut === 'perdu' ? 'cancelled' : 'pending') }}">{{ ucfirst($prospect->statut) }}</span></td>
                <td>
                    <a href="{{ route('employee.prospects.edit', $prospect) }}" class="btn-crm-edit">
                        <i class="fas fa-pen"></i> Edit
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center;color:var(--text-muted);padding:40px">
                    No prospects yet. <a href="{{ route('employee.prospects.create') }}" style="color:var(--accent)">Add one!</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($prospects->hasPages())
    <div style="padding:16px;border-top:1px solid var(--border)">
        {{ $prospects->links('pagination::simple-bootstrap-5') }}
    </div>
    @endif
</div>
@endsection