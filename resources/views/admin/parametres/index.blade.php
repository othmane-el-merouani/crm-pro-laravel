@extends('layouts.admin')
@section('title', 'Settings')
@section('subtitle', 'Application parameters')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span>Settings</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.parametres.create') }}" class="btn-crm-primary">
        <i class="fas fa-plus"></i> Add Setting
    </a>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.parametres.update') }}">
@csrf @method('PUT')

@forelse($parametres as $groupe => $items)
<div class="crm-card mb-4">
    <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:20px;text-transform:capitalize">
        <i class="fas fa-cog" style="color:var(--accent)"></i>
        {{ ucfirst($groupe) }}
    </h6>
    <div class="row g-3">
        @foreach($items as $i => $param)
        <input type="hidden" name="parametres[{{ $loop->parent->index * 100 + $i }}][cle]" value="{{ $param->cle }}">
        <div class="col-md-6">
            <label class="crm-label">
                {{ $param->description ?? $param->cle }}
                <span style="font-size:10px;color:var(--text-muted);margin-left:6px">({{ $param->cle }})</span>
            </label>
            <div style="display:flex;gap:8px;align-items:center">
                <input type="text"
                       name="parametres[{{ $loop->parent->index * 100 + $i }}][valeur]"
                       class="crm-form-control"
                       value="{{ $param->valeur }}">
                <form method="POST" action="{{ route('admin.parametres.destroy', $param) }}"
                      onsubmit="return confirm('Delete this setting?')" style="flex-shrink:0">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-crm-danger">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>
@empty
<div class="crm-card" style="text-align:center;padding:60px;color:var(--text-muted)">
    <i class="fas fa-cog" style="font-size:32px;opacity:0.3;display:block;margin-bottom:12px"></i>
    No settings yet. <a href="{{ route('admin.parametres.create') }}" style="color:var(--accent)">Add one!</a>
</div>
@endforelse

@if($parametres->count() > 0)
<div style="margin-top:8px">
    <button type="submit" class="btn-crm-primary">
        <i class="fas fa-save"></i> Save All Settings
    </button>
</div>
@endif
</form>
@endsection