@extends('layouts.admin')
@section('title', 'Interactions')
@section('subtitle', 'Communication history log')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span>Interactions</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.interactions.create') }}" class="btn-crm-primary">
        <i class="fas fa-plus"></i> Log Interaction
    </a>
@endsection

@section('content')
<div class="crm-card">
    @forelse($interactions as $interaction)
    <div style="display:flex;gap:16px;padding:16px 0;border-bottom:1px solid var(--border)">

        {{-- Icon --}}
        <div style="flex-shrink:0;width:40px;height:40px;border-radius:50%;background:rgba(108,99,255,0.1);display:flex;align-items:center;justify-content:center">
            <i class="fas {{ $interaction->type_icon }}" style="color:{{ $interaction->type_color }}"></i>
        </div>

        {{-- Content --}}
        <div style="flex:1">
            <div style="display:flex;justify-content:space-between;align-items:flex-start">
                <div>
                    <span style="background:rgba(108,99,255,0.15);color:{{ $interaction->type_color }};padding:2px 8px;border-radius:20px;font-size:11px;text-transform:capitalize">
                        {{ $interaction->type }}
                    </span>
                    <span style="font-size:11px;color:var(--text-muted);margin-left:8px">
                        with
                        <strong>{{ class_basename($interaction->objet_type) }}</strong>
                        #{{ $interaction->objet_id }}
                    </span>
                </div>
                <div style="display:flex;align-items:center;gap:12px">
                    <span style="font-size:11px;color:var(--text-muted)">
                        {{ $interaction->date_heure->format('M d, Y H:i') }}
                    </span>
                    <form method="POST" action="{{ route('admin.interactions.destroy', $interaction) }}"
                          onsubmit="return confirm('Delete this interaction?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-crm-danger" style="padding:4px 8px">
                            <i class="fas fa-trash" style="font-size:10px"></i>
                        </button>
                    </form>
                </div>
            </div>
            <div style="margin-top:8px;font-size:13px;line-height:1.5">
                {{ $interaction->resume }}
            </div>
            <div style="margin-top:6px;font-size:11px;color:var(--text-muted)">
                Logged by {{ $interaction->createdBy->name ?? 'N/A' }}
            </div>
        </div>
    </div>
    @empty
    <div style="text-align:center;padding:60px;color:var(--text-muted)">
        <i class="fas fa-comments" style="font-size:32px;opacity:0.3;display:block;margin-bottom:12px"></i>
        No interactions logged yet.
        <a href="{{ route('admin.interactions.create') }}" style="color:var(--accent)">Log one!</a>
    </div>
    @endforelse
</div>
@endsection