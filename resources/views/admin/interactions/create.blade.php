@extends('layouts.admin')
@section('title', 'Log Interaction')
@section('subtitle', 'Record a communication event')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <a href="{{ route('admin.interactions.index') }}" style="color:var(--text-muted);text-decoration:none">Interactions</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span style="color:var(--accent)">Log Interaction</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.interactions.index') }}" class="btn-crm-edit">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
<div class="crm-card" style="max-width:600px">
    <form method="POST" action="{{ route('admin.interactions.store') }}">
        @csrf
        <div class="row g-3">

            <div class="col-md-6">
                <label class="crm-label">Linked To (Type)</label>
                <select name="objet_type" id="objet_type" class="crm-form-control" required>
                    <option value="">Select type...</option>
                    <option value="App\Models\Prospect"    {{ old('objet_type') === 'App\Models\Prospect'    ? 'selected' : '' }}>Prospect</option>
                    <option value="App\Models\Opportunite" {{ old('objet_type') === 'App\Models\Opportunite' ? 'selected' : '' }}>Opportunity</option>
                </select>
                @error('objet_type')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label class="crm-label">Select Record</label>
                <select name="objet_id" id="objet_id" class="crm-form-control" required>
                    <option value="">Select type first...</option>
                </select>
                @error('objet_id')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label class="crm-label">Interaction Type</label>
                <select name="type" class="crm-form-control" required>
                    <option value="appel"   {{ old('type') === 'appel'   ? 'selected' : '' }}>📞 Appel</option>
                    <option value="email"   {{ old('type') === 'email'   ? 'selected' : '' }}>✉️ Email</option>
                    <option value="reunion" {{ old('type') === 'reunion' ? 'selected' : '' }}>🤝 Réunion</option>
                    <option value="note"    {{ old('type') === 'note'    ? 'selected' : '' }}>📝 Note</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="crm-label">Date & Time</label>
                <input type="datetime-local" name="date_heure" class="crm-form-control"
                       value="{{ old('date_heure', now()->format('Y-m-d\TH:i')) }}" required>
                @error('date_heure')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>

            <div class="col-12">
                <label class="crm-label">Summary (Resume)</label>
                <textarea name="resume" class="crm-form-control" rows="4"
                          placeholder="What happened during this interaction?"
                          required>{{ old('resume') }}</textarea>
                @error('resume')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>

            <div class="col-12" style="margin-top:8px">
                <button type="submit" class="btn-crm-primary">
                    <i class="fas fa-save"></i> Log Interaction
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
// Data passed from controller
const prospects    = @json($prospects->map(fn($p) => ['id' => $p->id, 'label' => $p->nom . ' ' . $p->prenom]));
const opportunites = @json($opportunites->map(fn($o) => ['id' => $o->id, 'label' => $o->titre]));

document.getElementById('objet_type').addEventListener('change', function() {
    const select = document.getElementById('objet_id');
    const items  = this.value === 'App\\Models\\Prospect' ? prospects : opportunites;

    if (!this.value) {
        select.innerHTML = '<option value="">Select type first...</option>';
        return;
    }

    select.innerHTML = '<option value="">Select record...</option>' +
        items.map(i => `<option value="${i.id}">${i.label}</option>`).join('');
});
</script>
@endpush