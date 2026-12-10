@extends('layouts.admin')
@section('title', 'Sales Teams')
@section('subtitle', 'Manage your sales teams')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span>Sales Teams</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.equipes.create') }}" class="btn-crm-primary">
        <i class="fas fa-plus"></i> New Team
    </a>
@endsection

@section('content')
<div class="row g-4">
    @forelse($equipes as $equipe)
    <div class="col-md-6">
        <div class="crm-card">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:16px">
                <div>
                    <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:16px">
                        {{ $equipe->nom }}
                    </div>
                    <div style="font-size:12px;color:var(--text-muted);margin-top:4px">
                        <i class="fas fa-user-tie" style="color:var(--accent)"></i>
                        Manager: {{ $equipe->manager->name ?? 'N/A' }}
                    </div>
                </div>
                <div style="display:flex;gap:6px">
                    <a href="{{ route('admin.equipes.edit', $equipe) }}" class="btn-crm-edit">
                        <i class="fas fa-pen"></i>
                    </a>
                    <a href="{{ route('admin.equipes.membres.index', $equipe) }}" class="btn-crm-edit">
                        <i class="fas fa-users"></i>
                    </a>
                    <form method="POST" action="{{ route('admin.equipes.destroy', $equipe) }}"
                          onsubmit="return confirm('Delete this team?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-crm-danger">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div style="border-top:1px solid var(--border);padding-top:12px;margin-top:4px">
                <div style="font-size:12px;color:var(--text-muted);margin-bottom:8px">
                    MEMBERS ({{ $equipe->membres->count() }})
                </div>
                @forelse($equipe->membres as $membre)
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px">
                    <div style="width:26px;height:26px;background:linear-gradient(135deg,var(--accent),var(--accent2));border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:#0a0a0f">
                        {{ strtoupper(substr($membre->user->name ?? 'M', 0, 1)) }}
                    </div>
                    <div style="font-size:13px">{{ $membre->user->name ?? 'N/A' }}</div>
                    <div style="font-size:11px;color:var(--text-muted)">{{ $membre->role }}</div>
                </div>
                @empty
                <div style="font-size:12px;color:var(--text-muted)">No members yet</div>
                @endforelse
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="crm-card" style="text-align:center;padding:60px;color:var(--text-muted)">
            <i class="fas fa-users" style="font-size:32px;opacity:0.3;display:block;margin-bottom:12px"></i>
            No teams yet. <a href="{{ route('admin.equipes.create') }}" style="color:var(--accent)">Create one!</a>
        </div>
    </div>
    @endforelse
</div>
@endsection