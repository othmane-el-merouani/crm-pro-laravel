@extends('layouts.admin')
@section('title', 'Upload File')
@section('subtitle', 'Attach a file to a record')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <a href="{{ route('admin.pieces.index') }}" style="color:var(--text-muted);text-decoration:none">Attachments</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span style="color:var(--accent)">Upload File</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.pieces.index') }}" class="btn-crm-edit">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
<div class="crm-card" style="max-width:560px">
    <form method="POST" action="{{ route('admin.pieces.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">

            <div class="col-md-6">
                <label class="crm-label">Linked To (Type)</label>
                <select name="objet_type" id="objet_type" class="crm-form-control" required>
                    <option value="">Select type...</option>
                    <option value="App\Models\Prospect"    {{ old('objet_type') === 'App\Models\Prospect'    ? 'selected' : '' }}>Prospect</option>
                    <option value="App\Models\Opportunite" {{ old('objet_type') === 'App\Models\Opportunite' ? 'selected' : '' }}>Opportunity</option>
                    <option value="App\Models\Client"      {{ old('objet_type') === 'App\Models\Client'      ? 'selected' : '' }}>Client</option>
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

            <div class="col-12">
                <label class="crm-label">File (max 10MB)</label>
                <input type="file" name="fichier" class="crm-form-control" required
                       style="padding:8px 14px">
                @error('fichier')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>

            <div class="col-12" style="margin-top:8px">
                <button type="submit" class="btn-crm-primary">
                    <i class="fas fa-upload"></i> Upload File
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
const prospects    = @json($prospects->map(fn($p) => ['id' => $p->id, 'label' => $p->nom . ' ' . $p->prenom]));
const opportunites = @json($opportunites->map(fn($o) => ['id' => $o->id, 'label' => $o->titre]));
const clients      = @json($clients->map(fn($c) => ['id' => $c->id, 'label' => $c->user->name ?? 'Client #'.$c->id]));

document.getElementById('objet_type').addEventListener('change', function() {
    const select = document.getElementById('objet_id');
    let items = [];

    if      (this.value === 'App\\Models\\Prospect')    items = prospects;
    else if (this.value === 'App\\Models\\Opportunite') items = opportunites;
    else if (this.value === 'App\\Models\\Client')      items = clients;

    if (!this.value) {
        select.innerHTML = '<option value="">Select type first...</option>';
        return;
    }

    select.innerHTML = '<option value="">Select record...</option>' +
        items.map(i => `<option value="${i.id}">${i.label}</option>`).join('');
});
</script>
@endpush