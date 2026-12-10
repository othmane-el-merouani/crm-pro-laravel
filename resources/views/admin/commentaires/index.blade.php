@extends('layouts.admin')
@section('title', 'Comments')
@section('subtitle', 'All comments across the system')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span>Comments</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.commentaires.create') }}" class="btn-crm-primary">
        <i class="fas fa-plus"></i> Add Comment
    </a>
@endsection

@section('content')
<div class="crm-card">
    @forelse($commentaires as $commentaire)
    <div style="display:flex;gap:14px;padding:16px 0;border-bottom:1px solid var(--border)">

        {{-- Avatar --}}
        <div style="flex-shrink:0;width:38px;height:38px;background:linear-gradient(135deg,var(--accent),var(--accent2));border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:#0a0a0f">
            {{ strtoupper(substr($commentaire->utilisateur->name ?? 'U', 0, 1)) }}
        </div>

        {{-- Content --}}
        <div style="flex:1">
            <div style="display:flex;justify-content:space-between;align-items:center">
                <div>
                    <span style="font-weight:600;font-size:13px">
                        {{ $commentaire->utilisateur->name ?? 'Unknown' }}
                    </span>
                    <span style="font-size:11px;color:var(--text-muted);margin-left:8px">
                        on <strong>{{ class_basename($commentaire->objet_type) }}</strong>
                        #{{ $commentaire->objet_id }}
                    </span>
                </div>
                <div style="display:flex;align-items:center;gap:12px">
                    <span style="font-size:11px;color:var(--text-muted)">
                        {{ $commentaire->created_at->diffForHumans() }}
                    </span>
                    <form method="POST" action="{{ route('admin.commentaires.destroy', $commentaire) }}"
                          onsubmit="return confirm('Delete this comment?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-crm-danger" style="padding:4px 8px">
                            <i class="fas fa-trash" style="font-size:10px"></i>
                        </button>
                    </form>
                </div>
            </div>
            <div style="margin-top:8px;font-size:13px;line-height:1.6;color:var(--text-secondary)">
                {{ $commentaire->contenu }}
            </div>
        </div>
    </div>
    @empty
    <div style="text-align:center;padding:60px;color:var(--text-muted)">
        <i class="fas fa-comment-slash" style="font-size:32px;opacity:0.3;display:block;margin-bottom:12px"></i>
        No comments yet.
        <a href="{{ route('admin.commentaires.create') }}" style="color:var(--accent)">Add one!</a>
    </div>
    @endforelse
</div>
@endsection