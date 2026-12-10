@extends('layouts.admin')
@section('title', 'Team Members')
@section('subtitle', 'Manage members of {{ $equipe->nom }}')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <a href="{{ route('admin.equipes.index') }}" style="color:var(--text-muted);text-decoration:none">Sales Teams</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span style="color:var(--accent)">Members</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.equipes.index') }}" class="btn-crm-edit">
        <i class="fas fa-arrow-left"></i> Back to Teams
    </a>
@endsection

@section('content')
<div class="row g-4">

    {{-- Current Members --}}
    <div class="col-md-7">
        <div class="crm-card">
            <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:20px">
                <i class="fas fa-users" style="color:var(--accent)"></i>
                {{ $equipe->nom }} — Members ({{ $equipe->membres->count() }})
            </h6>

            @if($equipe->membres->count())
            <table class="crm-table">
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Role in Team</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($equipe->membres as $membre)
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px">
                                <div style="width:32px;height:32px;background:linear-gradient(135deg,var(--accent),var(--accent2));border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:#0a0a0f">
                                    {{ strtoupper(substr($membre->user->name ?? 'M', 0, 1)) }}
                                </div>
                                <div>
                                    <div style="font-weight:500">{{ $membre->user->name ?? 'N/A' }}</div>
                                    <div style="font-size:11px;color:var(--text-muted)">{{ $membre->user->email ?? '' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span style="background:rgba(108,99,255,0.15);color:var(--accent);padding:3px 8px;border-radius:20px;font-size:12px">
                                {{ $membre->role }}
                            </span>
                        </td>
                        <td>
                            <form method="POST"
                                  action="{{ route('admin.equipes.membres.destroy', [$equipe, $membre]) }}"
                                  onsubmit="return confirm('Remove this member?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-crm-danger">
                                    <i class="fas fa-user-minus"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div style="text-align:center;padding:40px;color:var(--text-muted)">
                <i class="fas fa-users" style="font-size:32px;opacity:0.3;display:block;margin-bottom:12px"></i>
                No members yet. Add one from the form!
            </div>
            @endif
        </div>
    </div>

    {{-- Add Member Form --}}
    <div class="col-md-5">
        <div class="crm-card">
            <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:20px">
                <i class="fas fa-user-plus" style="color:var(--accent)"></i>
                Add Member
            </h6>
            <form method="POST" action="{{ route('admin.equipes.membres.store', $equipe) }}">
                @csrf
                <div class="row g-3">
                    <div class="col-12">
                        <label class="crm-label">Employee</label>
                        <select name="utilisateur_id" class="crm-form-control" required>
                            <option value="">Select employee...</option>
                            @forelse($available as $user)
                            <option value="{{ $user->id }}">
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                            @empty
                            <option value="" disabled>All employees already added</option>
                            @endforelse
                        </select>
                        @error('utilisateur_id')
                            <div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12">
                        <label class="crm-label">Role in Team</label>
                        <select name="role" class="crm-form-control">
                            <option value="Sales Rep">Sales Rep</option>
                            <option value="Team Lead">Team Lead</option>
                            <option value="Account Manager">Account Manager</option>
                            <option value="Sales Engineer">Sales Engineer</option>
                        </select>
                    </div>
                    <div class="col-12" style="margin-top:8px">
                        <button type="submit" class="btn-crm-primary" style="width:100%">
                            <i class="fas fa-user-plus"></i> Add to Team
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Manager info --}}
        <div class="crm-card" style="margin-top:16px">
            <div class="crm-label">Team Manager</div>
            <div style="display:flex;align-items:center;gap:10px;margin-top:8px">
                <div style="width:38px;height:38px;background:linear-gradient(135deg,#ffc107,#ff9800);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;color:#0a0a0f">
                    {{ strtoupper(substr($equipe->manager->name ?? 'M', 0, 1)) }}
                </div>
                <div>
                    <div style="font-weight:600">{{ $equipe->manager->name ?? 'N/A' }}</div>
                    <div style="font-size:11px;color:var(--text-muted)">{{ $equipe->manager->email ?? '' }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection