@extends('layouts.admin')
@section('title', 'Notifications')
@section('subtitle', 'Your notification inbox')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span>Notifications</span>
@endsection

@section('topbar-actions')
    <div style="display:flex;gap:8px">
        @if($notifications->where('lu_at', null)->count() > 0)
        <form method="POST" action="{{ route('admin.notifications.markAllRead') }}">
            @csrf @method('PATCH')
            <button type="submit" class="btn-crm-edit">
                <i class="fas fa-check-double"></i> Mark All Read
            </button>
        </form>
        @endif
        <a href="{{ route('admin.notifications.create') }}" class="btn-crm-primary">
            <i class="fas fa-plus"></i> Send Notification
        </a>
    </div>
@endsection

@section('content')
<div class="crm-card">
    @forelse($notifications as $notification)
    <div style="display:flex;gap:14px;padding:16px;border-radius:12px;margin-bottom:8px;background:{{ $notification->isLu() ? 'transparent' : 'rgba(108,99,255,0.05)' }};border:1px solid {{ $notification->isLu() ? 'transparent' : 'rgba(108,99,255,0.15)' }}">

        {{-- Icon --}}
        <div style="flex-shrink:0;width:40px;height:40px;border-radius:50%;background:{{ $notification->isLu() ? 'var(--bg-hover)' : 'rgba(108,99,255,0.15)' }};display:flex;align-items:center;justify-content:center">
            <i class="fas fa-bell" style="color:{{ $notification->isLu() ? 'var(--text-muted)' : 'var(--accent)' }}"></i>
        </div>

        {{-- Content --}}
        <div style="flex:1">
            <div style="display:flex;justify-content:space-between;align-items:flex-start">
                <div>
                    <div style="font-weight:{{ $notification->isLu() ? '400' : '600' }};font-size:14px">
                        {{ $notification->titre }}
                        @if(!$notification->isLu())
                        <span style="display:inline-block;width:7px;height:7px;background:var(--accent);border-radius:50%;margin-left:6px;vertical-align:middle"></span>
                        @endif
                    </div>
                    <div style="font-size:12px;color:var(--text-muted);margin-top:2px">
                        {{ $notification->type }} · {{ $notification->canal }}
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:8px">
                    <span style="font-size:11px;color:var(--text-muted)">
                        {{ $notification->created_at->diffForHumans() }}
                    </span>
                    @if(!$notification->isLu())
                    <form method="POST" action="{{ route('admin.notifications.markRead', $notification) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn-crm-edit" style="padding:4px 8px;font-size:11px">
                            <i class="fas fa-check"></i>
                        </button>
                    </form>
                    @endif
                    <form method="POST" action="{{ route('admin.notifications.destroy', $notification) }}"
                          onsubmit="return confirm('Delete this notification?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-crm-danger" style="padding:4px 8px">
                            <i class="fas fa-trash" style="font-size:10px"></i>
                        </button>
                    </form>
                </div>
            </div>
            <div style="margin-top:8px;font-size:13px;color:var(--text-secondary);line-height:1.5">
                {{ $notification->message }}
            </div>
        </div>
    </div>
    @empty
    <div style="text-align:center;padding:60px;color:var(--text-muted)">
        <i class="fas fa-bell-slash" style="font-size:32px;opacity:0.3;display:block;margin-bottom:12px"></i>
        No notifications yet!
    </div>
    @endforelse
</div>
@endsection