@extends('layouts.admin')
@section('title', 'Attachments')
@section('subtitle', 'All uploaded files')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span>Attachments</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.pieces.create') }}" class="btn-crm-primary">
        <i class="fas fa-upload"></i> Upload File
    </a>
@endsection

@section('content')
<div class="crm-card">
    <table class="crm-table">
        <thead>
            <tr>
                <th>File</th>
                <th>Linked To</th>
                <th>Size</th>
                <th>Uploaded By</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pieces as $piece)
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:10px">
                        <div style="width:36px;height:36px;background:rgba(108,99,255,0.1);border-radius:8px;display:flex;align-items:center;justify-content:center">
                            <i class="fas {{ $piece->icone }}" style="color:var(--accent)"></i>
                        </div>
                        <div>
                            <div style="font-weight:500;font-size:13px">{{ $piece->nom_fichier }}</div>
                            <div style="font-size:11px;color:var(--text-muted)">{{ $piece->mime }}</div>
                        </div>
                    </div>
                </td>
                <td>
                    <span style="background:rgba(108,99,255,0.1);color:var(--accent);padding:2px 8px;border-radius:20px;font-size:11px">
                        {{ class_basename($piece->objet_type) }} #{{ $piece->objet_id }}
                    </span>
                </td>
                <td style="color:var(--text-muted);font-size:13px">{{ $piece->taille_humain }}</td>
                <td style="font-size:13px">{{ $piece->uploadedBy->name ?? '—' }}</td>
                <td style="color:var(--text-muted);font-size:13px">
                    {{ $piece->created_at->format('M d, Y') }}
                </td>
                <td>
                    <div style="display:flex;gap:6px">
                        <a href="{{ route('admin.pieces.download', $piece) }}" class="btn-crm-edit">
                            <i class="fas fa-download"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.pieces.destroy', $piece) }}"
                              onsubmit="return confirm('Delete this file?')">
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
                <td colspan="6" style="text-align:center;color:var(--text-muted);padding:40px">
                    <i class="fas fa-paperclip" style="font-size:32px;opacity:0.3;display:block;margin-bottom:12px"></i>
                    No files uploaded yet.
                    <a href="{{ route('admin.pieces.create') }}" style="color:var(--accent)">Upload one!</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection