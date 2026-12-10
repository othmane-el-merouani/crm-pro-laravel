@extends('layouts.admin')
@section('title', 'New Opportunity')
@section('subtitle', 'Create a sales opportunity')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <a href="{{ route('admin.opportunites.index') }}" style="color:var(--text-muted);text-decoration:none">Opportunities</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span style="color:var(--accent)">New Opportunity</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.opportunites.index') }}" class="btn-crm-edit">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
<div class="crm-card" style="max-width:640px">
    <form method="POST" action="{{ route('admin.opportunites.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-12">
                <label class="crm-label">Title *</label>
                <input type="text" name="titre" class="crm-form-control"
                       placeholder="ex: ERP Implementation for Alaoui SARL"
                       value="{{ old('titre') }}" required>
                @error('titre')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="crm-label">Prospect *</label>
                <select name="prospect_id" class="crm-form-control" required>
                    <option value="">Select prospect...</option>
                    @foreach($prospects as $prospect)
                    <option value="{{ $prospect->id }}" {{ old('prospect_id') == $prospect->id ? 'selected' : '' }}>
                        {{ $prospect->nom }} {{ $prospect->prenom }}
                        @if($prospect->societe) — {{ $prospect->societe }} @endif
                    </option>
                    @endforeach
                </select>
                @error('prospect_id')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="crm-label">Owner *</label>
                <select name="owner_id" class="crm-form-control" required>
                    <option value="">Select owner...</option>
                    @foreach($owners as $owner)
                    <option value="{{ $owner->id }}" {{ old('owner_id') == $owner->id ? 'selected' : '' }}>
                        {{ $owner->name }}
                    </option>
                    @endforeach
                </select>
                @error('owner_id')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="crm-label">Pipeline</label>
                <select name="pipeline_vente_id" id="pipeline_select" class="crm-form-control">
                    <option value="">No pipeline</option>
                    @foreach($pipelines as $pipeline)
                    <option value="{{ $pipeline->id }}"
                            data-etapes="{{ json_encode($pipeline->etapes) }}"
                            {{ old('pipeline_vente_id') == $pipeline->id ? 'selected' : '' }}>
                        {{ $pipeline->nom }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="crm-label">Stage (Etape)</label>
                <select name="etape" id="etape_select" class="crm-form-control">
                    <option value="">Select pipeline first...</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="crm-label">Estimated Value (MAD)</label>
                <input type="number" name="valeur_estimee" step="0.01" min="0"
                       class="crm-form-control" value="{{ old('valeur_estimee', '0.00') }}" required>
            </div>
            <div class="col-md-6">
                <label class="crm-label">Probability: <span id="prob_val">50</span>%</label>
                <input type="range" name="probabilite" min="0" max="100"
                       value="{{ old('probabilite', 50) }}"
                       class="crm-form-control" style="padding:6px 0;cursor:pointer"
                       oninput="document.getElementById('prob_val').textContent = this.value">
            </div>
            <div class="col-12">
                <label class="crm-label">Expected Close Date</label>
                <input type="date" name="date_cloture_prevue" class="crm-form-control"
                       value="{{ old('date_cloture_prevue') }}">
            </div>
            <div class="col-12" style="margin-top:8px">
                <button type="submit" class="btn-crm-primary">
                    <i class="fas fa-plus"></i> Create Opportunity
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
// Dynamic stage dropdown based on selected pipeline
document.getElementById('pipeline_select').addEventListener('change', function() {
    const selected = this.options[this.selectedIndex];
    const etapes   = JSON.parse(selected.dataset.etapes || '[]');
    const select   = document.getElementById('etape_select');
    select.innerHTML = etapes.length
        ? etapes.map(e => `<option value="${e}">${e}</option>`).join('')
        : '<option value="">Select pipeline first...</option>';
});
</script>
@endpush