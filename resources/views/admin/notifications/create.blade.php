@extends('layouts.admin')
@section('title', 'Send Notification')
@section('subtitle', 'Send a notification to a user')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <a href="{{ route('admin.notifications.index') }}" style="color:var(--text-muted);text-decoration:none">Notifications</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span style="color:var(--accent)">New Notification</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.notifications.index') }}" class="btn-crm-edit">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
<div class="crm-card" style="max-width:560px">
    <form method="POST" action="{{ route('admin.notifications.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="crm-label">Send To</label>
                <select name="utilisateur_id" class="crm-form-control" required>
                    <option value="">Select user...</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('utilisateur_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                    @endforeach
                </select>
                @error('utilisateur_id')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="crm-label">Canal</label>
                <select name="canal" class="crm-form-control">
                    <option value="app">App</option>
                    <option value="email">Email</option>
                    <option value="sms">SMS</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="crm-label">Type</label>
                <input type="text" name="type" class="crm-form-control"
                       placeholder="ex: task_assigned, prospect_converted"
                       value="{{ old('type') }}" required>
                @error('type')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="crm-label">Title</label>
                <input type="text" name="titre" class="crm-form-control"
                       placeholder="ex: New task assigned"
                       value="{{ old('titre') }}" required>
                @error('titre')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="crm-label">Message</label>
                <textarea name="message" class="crm-form-control" rows="4"
                          placeholder="Notification message..."
                          required>{{ old('message') }}</textarea>
                @error('message')<div style="color:#ff6584;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>
            <div class="col-12" style="margin-top:8px">
                <button type="submit" class="btn-crm-primary">
                    <i class="fas fa-paper-plane"></i> Send Notification
                </button>
            </div>
        </div>
    </form>
</div>
@endsection