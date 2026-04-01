@extends('layouts.app')
@section('title', 'File a Complaint')

@push('styles')
<style>
    .back-link {
        display: inline-flex; align-items: center; gap: 6px;
        font-size: 13px; color: #64748b; text-decoration: none;
        margin-bottom: 16px; transition: color .15s;
    }
    .back-link:hover { color: #1a56a0; }
    .back-link svg { width: 15px; height: 15px; }
    .page-header { margin-bottom: 24px; }
    .page-header h1 { font-family: 'Outfit', sans-serif; font-size: 22px; font-weight: 700; color: #0f172a; }
    .page-header p  { font-size: 13px; color: #64748b; margin-top: 2px; }
    .form-card { background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; max-width: 640px; }
    .form-card-head { padding: 18px 24px; border-bottom: 1px solid #f1f5f9; }
    .form-card-head h2 { font-size: 15px; font-weight: 600; color: #0f172a; }
    .form-card-head p  { font-size: 12.5px; color: #64748b; margin-top: 3px; }
    .form-card-body { padding: 24px; }
    .form-group { margin-bottom: 20px; }
    .form-label { display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 7px; }
    .form-label span { color: #ef4444; margin-left: 2px; }
    .form-control {
        width: 100%; padding: 10px 14px;
        border: 1.5px solid #e2e8f0; border-radius: 8px;
        font-size: 14px; font-family: inherit; color: #1e293b;
        background: #fff; outline: none; transition: border-color .15s, box-shadow .15s;
    }
    .form-control:focus { border-color: #1a56a0; box-shadow: 0 0 0 3px rgba(26,86,160,.1); }
    .form-control.is-invalid { border-color: #ef4444; }
    textarea.form-control { resize: vertical; min-height: 120px; }
    .invalid-feedback { font-size: 12px; color: #ef4444; margin-top: 5px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .form-actions {
        display: flex; align-items: center; gap: 12px;
        padding: 18px 24px; border-top: 1px solid #f1f5f9;
    }
    .btn {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 9px 20px; border-radius: 8px; font-size: 13.5px;
        font-weight: 600; font-family: inherit; cursor: pointer;
        text-decoration: none; border: none; transition: all .15s;
    }
    .btn-primary { background: #1a56a0; color: #fff; }
    .btn-primary:hover { background: #0f3460; }
    .btn-outline { background: #fff; color: #64748b; border: 1.5px solid #e2e8f0; }
    .btn-outline:hover { border-color: #94a3b8; color: #374151; }
    .char-count { font-size: 11.5px; color: #94a3b8; margin-top: 5px; text-align: right; }
</style>
@endpush

@section('content')
<a href="{{ route('complaints.index') }}" class="back-link">
    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
    </svg>
    Back to Complaints
</a>

<div class="page-header">
    <h1>File a Complaint</h1>
    <p>Submit your complaint and the barangay will review it promptly</p>
</div>

<div class="form-card">
    <div class="form-card-head">
        <h2>Complaint Form</h2>
        <p>Please provide accurate and complete information.</p>
    </div>

    <form method="POST" action="{{ route('complaints.store') }}">
        @csrf
        <div class="form-card-body">

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="name">Complainant Name <span>*</span></label>
                    <input
                        id="name" type="text" name="name"
                        class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                        value="{{ old('name', auth()->user()->name) }}"
                        required placeholder="Your full name"
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="complaint_type">Complaint Type <span>*</span></label>
                    <select
                        id="complaint_type" name="complaint_type"
                        class="form-control {{ $errors->has('complaint_type') ? 'is-invalid' : '' }}"
                        required
                    >
                        <option value="" disabled {{ old('complaint_type') ? '' : 'selected' }}>
                            Select type...
                        </option>
                        @foreach ($types as $value => $label)
                            <option value="{{ $value }}" {{ old('complaint_type') === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('complaint_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="address">Address of Incident <span>*</span></label>
                <input
                    id="address" type="text" name="address"
                    class="form-control {{ $errors->has('address') ? 'is-invalid' : '' }}"
                    value="{{ old('address') }}"
                    required placeholder="Street, Purok, or specific location"
                >
                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="description">Description <span>*</span></label>
                <textarea
                    id="description" name="description"
                    class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}"
                    required placeholder="Describe the incident in detail — what happened, when it happened, and who is involved..."
                    maxlength="2000"
                    oninput="updateCount(this)"
                >{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="char-count"><span id="charCount">0</span> / 2000 characters</div>
            </div>

        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Submit Complaint</button>
            <a href="{{ route('complaints.index') }}" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function updateCount(el) {
    document.getElementById('charCount').textContent = el.value.length;
}
document.getElementById('description') && updateCount(document.getElementById('description'));
</script>
@endpush