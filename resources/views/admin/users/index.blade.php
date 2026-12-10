@extends('layouts.admin')
@section('title', 'Employees')
@section('subtitle', 'Manage your team members')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span>Employees</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.users.create') }}" class="btn-crm-primary">
        <i class="fas fa-plus"></i> Add Employee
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
                <th>Status</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:10px">
                        <div style="width:32px;height:32px;background:linear-gradient(135deg,#6c63ff,#ff6584);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;flex-shrink:0">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        {{ $user->name }}
                    </div>
                </td>
                <td style="color:var(--text-muted)">{{ $user->email }}</td>
                <td>{{ $user->phone ?? '—' }}</td>
                <td><span class="badge-{{ $user->status }}">{{ ucfirst($user->status) }}</span></td>
                <td style="color:var(--text-muted)">{{ $user->created_at->format('M d, Y') }}</td>
                <td>
                    <div style="display:flex;gap:6px">
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn-crm-edit">
                            <i class="fas fa-pen"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                              onsubmit="return confirm('Delete this employee?')">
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
                <td colspan="6" style="text-align:center;color:var(--text-muted);padding:40px">
                    <i class="fas fa-users" style="font-size:32px;margin-bottom:12px;display:block;opacity:0.3"></i>
                    No employees yet. <a href="{{ route('admin.users.create') }}" style="color:var(--accent)">Add one!</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($users->hasPages())
    <div style="padding:16px;border-top:1px solid var(--border)">
        {{ $users->links('pagination::simple-bootstrap-5') }}
    </div>
    @endif

</div>
@endsection