@extends('layouts.admin')
@section('title', 'Clients')
@section('subtitle', 'Manage your client accounts')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span>Clients</span>
@endsection

@section('topbar-actions')

    <a href="{{ route('admin.clients.export') }}" class="btn-crm-edit">
        <i class="fas fa-download"></i> Export CSV
    </a>

    <a href="{{ route('admin.clients.create') }}" class="btn-crm-primary">
        <i class="fas fa-plus"></i> Add Client
    </a>
@endsection

@section('content')
<div class="crm-card">

    {{-- Search bar --}}
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px">
        <div style="position:relative;flex:1;max-width:360px">
            <i class="fas fa-search" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:13px"></i>
            <input type="text" id="search-input" placeholder="Search by name, email or company..."
                   class="crm-form-control" style="padding-left:36px"
                   value="{{ request('search') }}">
        </div>
        @if(request('search'))
        <a href="{{ route('admin.clients.index') }}" class="btn-crm-edit">
            <i class="fas fa-times"></i> Clear
        </a>
        @endif
        <div style="color:var(--text-muted);font-size:13px;margin-left:auto">
            {{ $clients->total() }} client{{ $clients->total() > 1 ? 's' : '' }}
        </div>
    </div>

    <table class="crm-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Company</th>
                <th>Address</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($clients as $client)
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:10px">
                        <div style="width:32px;height:32px;background:linear-gradient(135deg,#ff6584,#6c63ff);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;flex-shrink:0">
                            {{ strtoupper(substr($client->user->name ?? 'C', 0, 1)) }}
                        </div>
                        {{ $client->user->name ?? 'N/A' }}
                    </div>
                </td>
                <td style="color:var(--text-muted)">{{ $client->user->email ?? 'N/A' }}</td>
                <td>{{ $client->user->phone ?? '—' }}</td>
                <td>{{ $client->company ?? '—' }}</td>
                <td>{{ $client->adresse ? $client->adresse->ville . ', ' . $client->adresse->pays : '—' }}</td>
                <td><span class="badge-{{ $client->user->status ?? 'active' }}">{{ ucfirst($client->user->status ?? 'active') }}</span></td>
                <td>
                    <div style="display:flex;gap:6px">
                        <a href="{{ route('admin.clients.edit', $client) }}" class="btn-crm-edit">
                            <i class="fas fa-pen"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.clients.destroy', $client) }}"
                              onsubmit="return confirm('Delete this client?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-crm-danger">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;color:var(--text-muted);padding:40px">
                    <i class="fas fa-user-tie" style="font-size:32px;margin-bottom:12px;display:block;opacity:0.3"></i>
                    @if(request('search'))
                        No clients found for "{{ request('search') }}".
                        <a href="{{ route('admin.clients.index') }}" style="color:var(--accent)">Clear search</a>
                    @else
                        No clients yet. <a href="{{ route('admin.clients.create') }}" style="color:var(--accent)">Add one!</a>
                    @endif
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($clients->hasPages())
    <div style="padding:16px;border-top:1px solid var(--border)">
        {{ $clients->links('pagination::simple-bootstrap-5') }}
    </div>
    @endif

</div>

<script>
let searchTimer;
const searchInput = document.getElementById('search-input');

// Restore focus if search param exists
if (window.location.search.includes('search=')) {
    searchInput.focus();
    const val = searchInput.value;
    searchInput.value = '';
    searchInput.value = val; // puts cursor at end
}

searchInput.addEventListener('input', function() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        const val = this.value.trim();
        const url = new URL(window.location.href);
        if (val) {
            url.searchParams.set('search', val);
        } else {
            url.searchParams.delete('search');
        }
        window.location.href = url.toString();
    }, 600);
});
</script>
@endsection