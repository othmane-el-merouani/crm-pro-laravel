@extends('layouts.admin')
@section('title', 'Activity Log')
@section('subtitle', 'System-wide activity journal')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span>Activity Log</span>
@endsection

@section('topbar-actions')
    @if($logs->total() > 0)
    <form method="POST" action="{{ route('admin.journal.clear') }}"
          onsubmit="return confirm('Clear entire activity log? This cannot be undone!')">
        @csrf @method('DELETE')
        <button type="submit" class="btn-crm-danger">
            <i class="fas fa-trash"></i> Clear All
        </button>
    </form>
    @endif
@endsection

@section('content')
<div class="crm-card">
    @forelse($logs as $log)
    <div style="display:flex;gap:14px;padding:14px 0;border-bottom:1px solid var(--border)">

        {{-- Avatar --}}
        <div style="flex-shrink:0;width:36px;height:36px;background:rgba(108,99,255,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:var(--accent)">
            {{ strtoupper(substr($log->utilisateur->name ?? '?', 0, 1)) }}
        </div>

        {{-- Content --}}
        <div style="flex:1">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:8px">
                <div>
                    <span style="font-weight:600;font-size:13px">
                        {{ $log->utilisateur->name ?? 'System' }}
                    </span>
                    <span style="font-size:13px;color:var(--text-muted);margin-left:6px">
                        {{ $log->action }}
                    </span>
                    @if($log->objet_type)
                    <span style="background:rgba(108,99,255,0.1);color:var(--accent);padding:2px 8px;border-radius:20px;font-size:11px;margin-left:6px">
                        {{ class_basename($log->objet_type) }}
                        @if($log->objet_id) #{{ $log->objet_id }} @endif
                    </span>
                    @endif
                </div>
                <div style="display:flex;align-items:center;gap:10px">
                    <span style="font-size:11px;color:var(--text-muted)">
                        {{ $log->created_at->format('M d, Y H:i:s') }}
                    </span>
                    <form method="POST" action="{{ route('admin.journal.destroy', $log) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-crm-danger" style="padding:3px 8px">
                            <i class="fas fa-times" style="font-size:10px"></i>
                        </button>
                    </form>
                </div>
            </div>

            {{-- IP & Agent --}}
            <div style="margin-top:4px;font-size:11px;color:var(--text-muted)">
                @if($log->ip)
                <i class="fas fa-map-marker-alt" style="margin-right:4px"></i>{{ $log->ip }}
                @endif
                @if($log->user_agent)
                &nbsp;·&nbsp;
                <i class="fas fa-desktop" style="margin-right:4px"></i>
                {{ Str::limit($log->user_agent, 60) }}
                @endif
            </div>

            {{-- Before / After data --}}
            @if($log->donnees_avant || $log->donnees_apres)
            <div style="margin-top:8px;display:flex;gap:8px;flex-wrap:wrap">
                @if($log->donnees_avant)
                <div style="background:rgba(255,101,132,0.07);border:1px solid rgba(255,101,132,0.15);border-radius:8px;padding:8px 12px;font-size:11px;font-family:monospace;max-width:300px;overflow-x:auto">
                    <div style="color:#ff6584;font-weight:700;margin-bottom:4px">BEFORE</div>
                    @foreach($log->donnees_avant as $key => $val)
                    <div><span style="color:var(--text-muted)">{{ $key }}:</span> {{ is_array($val) ? json_encode($val) : $val }}</div>
                    @endforeach
                </div>
                @endif
                @if($log->donnees_apres)
                <div style="background:rgba(67,233,123,0.07);border:1px solid rgba(67,233,123,0.15);border-radius:8px;padding:8px 12px;font-size:11px;font-family:monospace;max-width:300px;overflow-x:auto">
                    <div style="color:#43e97b;font-weight:700;margin-bottom:4px">AFTER</div>
                    @foreach($log->donnees_apres as $key => $val)
                    <div><span style="color:var(--text-muted)">{{ $key }}:</span> {{ is_array($val) ? json_encode($val) : $val }}</div>
                    @endforeach
                </div>
                @endif
            </div>
            @endif
        </div>
    </div>
    @empty
    <div style="text-align:center;padding:60px;color:var(--text-muted)">
        <i class="fas fa-history" style="font-size:32px;opacity:0.3;display:block;margin-bottom:12px"></i>
        No activity logged yet.
    </div>
    @endforelse
</div>

{{-- Pagination --}}
@if($logs->hasPages())
<div style="padding:16px;border-top:1px solid var(--border)">
    {{ $logs->links('pagination::simple-bootstrap-5') }}
</div>
@endif
@endsection