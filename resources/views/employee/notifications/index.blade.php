@extends('layouts.employee')
@section('title', 'Notifications')
@section('subtitle', 'Your notification inbox')

@section('content')
<div class="crm-card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
        <div>
            <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin:0">
                Notifications
                @if($unreadCount > 0)
                <span style="background:#ff6584;color:white;font-size:11px;padding:2px 8px;border-radius:20px;margin-left:8px">
                    {{ $unreadCount }} new
                </span>
                @endif
            </h6>
        </div>
    </div>

    @forelse($notifications as $notif)
    <div style="display:flex;gap:14px;padding:16px;border-radius:12px;margin-bottom:8px;background:{{ $notif->lu_at ? 'transparent' : 'rgba(67,233,123,0.05)' }};border:1px solid {{ $notif->lu_at ? 'var(--border)' : 'rgba(67,233,123,0.15)' }}">
        <div style="width:40px;height:40px;border-radius:50%;background:{{ $notif->lu_at ? 'var(--bg-hover)' : 'rgba(67,233,123,0.15)' }};display:flex;align-items:center;justify-content:center;flex-shrink:0">
            <i class="fas fa-bell" style="color:{{ $notif->lu_at ? 'var(--text-muted)' : 'var(--accent)' }};font-size:14px"></i>
        </div>
        <div style="flex:1">
            <div style="font-weight:600;font-size:14px;margin-bottom:4px">
                {{ $notif->titre }}
                @if(!$notif->lu_at)
                <span style="background:rgba(67,233,123,0.2);color:var(--accent);font-size:10px;padding:2px 6px;border-radius:10px;margin-left:6px">NEW</span>
                @endif
            </div>
            <div style="color:var(--text-muted);font-size:13px;margin-bottom:6px">{{ $notif->message }}</div>
            <div style="font-size:11px;color:var(--text-muted)">
                <i class="fas fa-clock me-1"></i>{{ $notif->created_at->diffForHumans() }}
                @if($notif->lu_at)
                — <i class="fas fa-check me-1"></i>Read {{ \Carbon\Carbon::parse($notif->lu_at)->diffForHumans() }}
                @endif
            </div>
        </div>
    </div>
    @empty
    <div style="text-align:center;padding:60px 20px;color:var(--text-muted)">
        <i class="fas fa-bell-slash" style="font-size:40px;opacity:0.2;display:block;margin-bottom:16px"></i>
        <div style="font-size:16px;font-weight:600;margin-bottom:8px">No notifications yet</div>
        <div style="font-size:13px">You'll see notifications from your admin here</div>
    </div>
    @endforelse
</div>
@endsection