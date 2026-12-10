@extends('layouts.admin')
@section('title', 'New Pipeline')
@section('subtitle', 'Create a sales pipeline')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <a href="{{ route('admin.pipelines.index') }}" style="color:var(--text-muted);text-decoration:none">Pipelines</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span style="color:var(--accent)">New Pipeline</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.pipelines.index') }}" class="btn-crm-edit">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
<div class="crm-card" style="max-width:560px">
    <form method="POST" action="{{ route('admin.pipelines.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-12">
                <label class="crm-label">Pipeline Name</label>
                <input type="text" name="nom" class="crm-form-control"
                       placeholder="ex: Standard Sales Pipeline"
                       value="{{ old('nom') }}" required>
                @error('nom')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="crm-label">Stages (comma separated)</label>
                <input type="text" name="etapes" class="crm-form-control"
                       placeholder="ex: Prospect, Contacté, Démo, Proposition, Négociation, Conclu"
                       value="{{ old('etapes') }}" required>
                <div style="font-size:11px;color:var(--text-muted);margin-top:6px">
                    Separate each stage with a comma
                </div>
                @error('etapes')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>

            {{-- Live preview --}}
            <div class="col-12">
                <label class="crm-label">Preview</label>
                <div id="preview" style="display:flex;gap:4px;flex-wrap:wrap;min-height:32px;padding:8px;background:var(--bg-hover);border-radius:10px">
                    <span style="color:var(--text-muted);font-size:12px">Start typing stages...</span>
                </div>
            </div>

            <div class="col-12" style="margin-top:8px">
                <button type="submit" class="btn-crm-primary">
                    <i class="fas fa-plus"></i> Create Pipeline
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.querySelector('[name="etapes"]').addEventListener('input', function() {
    const stages = this.value.split(',').map(s => s.trim()).filter(s => s);
    const preview = document.getElementById('preview');
    if (!stages.length) {
        preview.innerHTML = '<span style="color:var(--text-muted);font-size:12px">Start typing stages...</span>';
        return;
    }
    preview.innerHTML = stages.map((s, i) =>
        `<div style="display:flex;align-items:center;gap:4px">
            <span style="background:rgba(108,99,255,0.15);color:var(--accent);padding:4px 10px;border-radius:20px;font-size:12px">${s}</span>
            ${i < stages.length - 1 ? '<i class="fas fa-chevron-right" style="color:var(--text-muted);font-size:10px"></i>' : ''}
        </div>`
    ).join('');
});
</script>
@endpush