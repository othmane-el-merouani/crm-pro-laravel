@extends('layouts.employee')
@section('title', 'Clients')
@section('subtitle', 'Manage client accounts')

@section('topbar-actions')
    <a href="{{ route('employee.clients.create') }}" class="btn-crm-primary">
        <i class="fas fa-plus"></i> Add Client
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
                <th>Company</th>
                <th>City</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($clients as $client)
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:10px">
                        <div style="width:32px;height:32px;background:linear-gradient(135deg,#43e97b,#38f9d7);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;color:#0a0a0f;flex-shrink:0">
                            {{ strtoupper(substr($client->user->name ?? 'C', 0, 1)) }}
                        </div>
                        {{ $client->user->name ?? 'N/A' }}
                    </div>
                </td>
                <td style="color:var(--text-muted)">{{ $client->user->email ?? 'N/A' }}</td>
                <td>{{ $client->user->phone ?? '—' }}</td>
                <td>{{ $client->company ?? '—' }}</td>
                <td>{{ $client->adresse->ville ?? '—' }}</td>
                <td>
                    <a href="{{ route('employee.clients.edit', $client) }}" class="btn-crm-edit">
                        <i class="fas fa-pen"></i> Edit
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center;color:var(--text-muted);padding:40px">
                    No clients yet. <a href="{{ route('employee.clients.create') }}" style="color:var(--accent)">Add one!</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection