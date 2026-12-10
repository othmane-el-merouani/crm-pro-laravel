@extends('layouts.admin')
@section('title', 'Prospects')
@section('subtitle', 'Manage your potential clients')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span>Prospects</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.prospects.create') }}" class="btn-crm-primary">
        <i class="fas fa-plus"></i> Add Prospect
    </a>
@endsection

@section('content')
<div class="crm-card">

    <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px">
        <div style="position:relative;flex:1;max-width:360px">
            <i class="fas fa-search" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:13px"></i>
            <input type="text" id="search-input" placeholder="Search by name, email, phone..."
                   class="crm-form-control" style="padding-left:36px"
                   value="{{ request('search') }}">
        </div>
        @if(request('search'))
        <a href="{{ route('admin.prospects.index') }}" class="btn-crm-edit">
            <i class="fas fa-times"></i> Clear
        </a>
        @endif
        <div style="color:var(--text-muted);font-size:13px;margin-left:auto">
            {{ $prospects->total() }} prospect{{ $prospects->total() > 1 ? 's' : '' }}
        </div>
    </div>

    <table class="crm-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Company</th>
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
                <td><div style="font-weight:500">{{ $prospect->nom_complet }}</div></td>
                <td style="color:var(--text-muted)">{{ $prospect->societe ?? '—' }}</td>
                <td style="color:var(--text-muted)">{{ $prospect->email ?? '—' }}</td>
                <td>{{ $prospect->telephone ?? '—' }}</td>
                <td>
                    @if($prospect->source)
                    <span style="background:rgba(108,99,255,0.15);color:var(--accent);padding:3px 8px;border-radius:20px;font-size:11px">
                        {{ $prospect->source }}
                    </span>
                    @else —
                    @endif
                </td>
                <td>
                    @php
                        $colors = [
                            'nouveau'  => ['bg' => 'rgba(56,249,215,0.15)',  'color' => '#38f9d7'],
                            'contacte' => ['bg' => 'rgba(108,99,255,0.15)', 'color' => '#6c63ff'],
                            'qualifie' => ['bg' => 'rgba(255,193,7,0.15)',  'color' => '#ffc107'],
                            'converti' => ['bg' => 'rgba(67,233,123,0.15)', 'color' => '#43e97b'],
                            'perdu'    => ['bg' => 'rgba(255,101,132,0.15)','color' => '#ff6584'],
                        ];
                        $c = $colors[$prospect->statut] ?? $colors['nouveau'];
                    @endphp
                    <span style="background:{{ $c['bg'] }};color:{{ $c['color'] }};padding:4px 10px;border-radius:20px;font-size:12px">
                        {{ ucfirst($prospect->statut) }}
                    </span>
                </td>
                <td>
                    <div style="display:flex;gap:6px">
                        <a href="{{ route('admin.prospects.show', $prospect) }}" class="btn-crm-edit">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('admin.prospects.edit', $prospect) }}" class="btn-crm-edit">
                            <i class="fas fa-pen"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.prospects.destroy', $prospect) }}"
                              onsubmit="return confirm('Delete this prospect?')">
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
                <td colspan="7" style="text-align:center;color:var(--text-muted);padding:40px">
                    <i class="fas fa-user-clock" style="font-size:32px;opacity:0.3;display:block;margin-bottom:12px"></i>
                    @if(request('search'))
                        No prospects found for "{{ request('search') }}".
                        <a href="{{ route('admin.prospects.index') }}" style="color:var(--accent)">Clear search</a>
                    @else
                        No prospects yet. <a href="{{ route('admin.prospects.create') }}" style="color:var(--accent)">Add one!</a>
                    @endif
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

<script>
let searchTimer;
const searchInput = document.getElementById('search-input');
if (window.location.search.includes('search=')) {
    searchInput.focus();
    const val = searchInput.value;
    searchInput.value = '';
    searchInput.value = val;
}
searchInput.addEventListener('input', function() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        const val = this.value.trim();
        const url = new URL(window.location.href);
        if (val) { url.searchParams.set('search', val); }
        else { url.searchParams.delete('search'); }
        window.location.href = url.toString();
    }, 600);
});
</script>
@endsection