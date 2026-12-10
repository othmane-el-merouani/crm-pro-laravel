@extends('layouts.admin')
@section('title', 'Quotes (Devis)')
@section('subtitle', 'Manage client quotes')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span>Quotes (Devis)</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.devis.create') }}" class="btn-crm-primary">
        <i class="fas fa-plus"></i> New Quote
    </a>
@endsection

@section('content')
<div class="crm-card">
    <table class="crm-table">
        <thead>
            <tr>
                <th>Number</th>
                <th>Client</th>
                <th>Date</th>
                <th>Total</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($devis as $d)
            <tr>
                <td>
                    <span style="font-family:'Syne',sans-serif;font-weight:700;color:var(--accent)">
                        {{ $d->numero }}
                    </span>
                </td>
                <td>{{ $d->client->user->name ?? '—' }}</td>
                <td style="color:var(--text-muted)">{{ $d->date->format('M d, Y') }}</td>
                <td>
                    <span style="font-weight:600">{{ number_format($d->total, 2) }} MAD</span>
                </td>
                <td>
                    @php
                        $colors = [
                            'brouillon' => ['rgba(150,150,150,0.15)', '#aaaaaa'],
                            'envoye'    => ['rgba(108,99,255,0.15)',  '#6c63ff'],
                            'accepte'   => ['rgba(67,233,123,0.15)',  '#43e97b'],
                            'refuse'    => ['rgba(255,101,132,0.15)', '#ff6584'],
                            'expire'    => ['rgba(255,193,7,0.15)',   '#ffc107'],
                        ];
                        $c = $colors[$d->statut] ?? $colors['brouillon'];
                    @endphp
                    <span style="background:{{ $c[0] }};color:{{ $c[1] }};padding:4px 10px;border-radius:20px;font-size:12px">
                        {{ ucfirst($d->statut) }}
                    </span>
                </td>
                <td>
                    <div style="display:flex;gap:6px">
                        <a href="{{ route('admin.devis.show', $d) }}" class="btn-crm-edit">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('admin.devis.edit', $d) }}" class="btn-crm-edit">
                            <i class="fas fa-pen"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.devis.destroy', $d) }}"
                              onsubmit="return confirm('Delete this quote?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-crm-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center;color:var(--text-muted);padding:40px">
                    <i class="fas fa-file-invoice" style="font-size:32px;opacity:0.3;display:block;margin-bottom:12px"></i>
                    No quotes yet. <a href="{{ route('admin.devis.create') }}" style="color:var(--accent)">Create one!</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection