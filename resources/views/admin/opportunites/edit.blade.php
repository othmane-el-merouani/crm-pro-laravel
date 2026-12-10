@extends('layouts.admin')
@section('title', 'Edit Opportunity')
@section('subtitle', 'Update opportunity details')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <a href="{{ route('admin.opportunites.index') }}" style="color:var(--text-muted);text-decoration:none">Opportunities</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span style="color:var(--accent)">Edit</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.opportunites.index') }}" class="btn-crm-edit">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
<div class="crm-card" style="max-width:640px">
    <form method="POST" action="{{ route('admin.opportunites.update', $opportunite) }}">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-12">
                <label class="crm-label">Title *</label>
                <input type="text" name="titre" class="crm-form-control"
                       value="{{ old('titre', $opportunite->titre) }}" required>
            </div>
            <div class="col-md-6">
                <label class="crm-label">Prospect *</label>
                <select name="prospect_id" class="crm-form-control" required>
                    @foreach($prospects as $prospect)
                    <option value="{{ $prospect->id }}" {{ $opportunite->prospect_id == $prospect->id ? 'selected' : '' }}>
                        {{ $prospect->nom }} {{ $prospect->prenom }}
                        @if($prospect->societe) — {{ $prospect->societe }} @endif
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="crm-label">Owner *</label>
                <select name="owner_id" class="crm-form-control" required>
                    @foreach($owners as $owner)
                    <option value="{{ $owner->id }}" {{ $opportunite->owner_id == $owner->id ? 'selected' : '' }}>
                        {{ $owner->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="crm-label">Pipeline</label>
                <select name="pipeline_vente_id" id="pipeline_select" class="crm-form-control">
                    <option value="">No pipeline</option>
                    @foreach($pipelines as $pipeline)
                    <option value="{{ $pipeline->id }}"
                            data-etapes="{{ json_encode($pipeline->etapes) }}"
                            {{ $opportunite->pipeline_vente_id == $pipeline->id ? 'selected' : '' }}>
                        {{ $pipeline->nom }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="crm-label">Stage (Etape)</label>
                <select name="etape" id="etape_select" class="crm-form-control">
                    @if($opportunite->pipeline)
                        @foreach($opportunite->pipeline->etapes as $etape)
                        <option value="{{ $etape }}" {{ $opportunite->etape === $etape ? 'selected' : '' }}>
                            {{ $etape }}
                        </option>
                        @endforeach
                    @else
                        <option value="{{ $opportunite->etape }}">{{ $opportunite->etape ?? 'Select pipeline first...' }}</option>
                    @endif
                </select>
            </div>
            <div class="col-md-6">
                <label class="crm-label">Estimated Value (MAD)</label>
                <input type="number" name="valeur_estimee" step="0.01" min="0"
                       class="crm-form-control" value="{{ old('valeur_estimee', $opportunite->valeur_estimee) }}" required>
            </div>
            <div class="col-md-6">
                <label class="crm-label">Probability: <span id="prob_val">{{ $opportunite->probabilite }}</span>%</label>
                <input type="range" name="probabilite" min="0" max="100"
                       value="{{ old('probabilite', $opportunite->probabilite) }}"
                       class="crm-form-control" style="padding:6px 0;cursor:pointer"
                       oninput="document.getElementById('prob_val').textContent = this.value">
            </div>
            <div class="col-12">
                <label class="crm-label">Expected Close Date</label>
                <input type="date" name="date_cloture_prevue" class="crm-form-control"
                       value="{{ old('date_cloture_prevue', $opportunite->date_cloture_prevue?->format('Y-m-d')) }}">
            </div>
            <div class="col-12" style="margin-top:8px">
                <button type="submit" class="btn-crm-primary">
                    <i class="fas fa-save"></i> Save Changes
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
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