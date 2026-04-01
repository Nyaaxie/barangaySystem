@extends('layouts.app')
@section('title', 'Request Certificate')

@push('styles')
<style>
    .page-header { margin-bottom: 24px; }
    .page-header h1 { font-family: 'Outfit', sans-serif; font-size: 22px; font-weight: 700; color: #0f172a; }
    .page-header p  { font-size: 13px; color: #64748b; margin-top: 2px; }
    .back-link {
        display: inline-flex; align-items: center; gap: 6px;
        font-size: 13px; color: #64748b; text-decoration: none;
        margin-bottom: 16px; transition: color .15s;
    }
    .back-link:hover { color: #1a56a0; }
    .back-link svg { width: 15px; height: 15px; }
    .form-card {
        background: #fff; border-radius: 12px;
        border: 1px solid #e2e8f0; max-width: 640px;
    }
    .form-card-head {
        padding: 18px 24px; border-bottom: 1px solid #f1f5f9;
    }
    .form-card-head h2 { font-size: 15px; font-weight: 600; color: #0f172a; }
    .form-card-head p  { font-size: 12.5px; color: #64748b; margin-top: 3px; }
    .form-card-body { padding: 24px; }
    .form-group { margin-bottom: 20px; }
    .form-label {
        display: block; font-size: 13px; font-weight: 600;
        color: #374151; margin-bottom: 7px;
    }
    .form-label span { color: #ef4444; margin-left: 2px; }
    .form-control {
        width: 100%; padding: 10px 14px;
        border: 1.5px solid #e2e8f0; border-radius: 8px;
        font-size: 14px; font-family: inherit; color: #1e293b;
        background: #fff; outline: none; transition: border-color .15s, box-shadow .15s;
    }
    .form-control:focus {
        border-color: #1a56a0;
        box-shadow: 0 0 0 3px rgba(26,86,160,.1);
    }
    .form-control.is-invalid { border-color: #ef4444; }
    .invalid-feedback { font-size: 12px; color: #ef4444; margin-top: 5px; }
    .form-hint { font-size: 12px; color: #94a3b8; margin-top: 5px; }
    .info-box {
        background: #f0f4f9; border-radius: 8px;
        padding: 14px 16px; margin-bottom: 20px;
        font-size: 13px; color: #475569; line-height: 1.6;
        border-left: 3px solid #1a56a0;
    }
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
    .btn-outline {
        background: #fff; color: #64748b;
        border: 1.5px solid #e2e8f0;
    }
    .btn-outline:hover { border-color: #94a3b8; color: #374151; }
</style>
@endpush

@section('content')
<a href="{{ route('certificates.index') }}" class="back-link">
    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
    </svg>
    Back to Certificates
</a>

<div class="page-header">
    <h1>Request a Certificate</h1>
    <p>Fill out the form below and wait for admin approval</p>
</div>

<div class="form-card">
    <div class="form-card-head">
        <h2>Certificate Request Form</h2>
        <p>Processing usually takes 1–3 business days after approval.</p>
    </div>

    <form method="POST" action="{{ route('certificates.store') }}">
        @csrf
        <div class="form-card-body">

            <div class="info-box">
                Make sure your information at the barangay hall is up to date before requesting a certificate. Your name and address on the certificate will be based on your registered resident record.
            </div>

            <div class="form-group">
                <label class="form-label" for="certificate_type">
                    Certificate Type <span>*</span>
                </label>
                <select
                    id="certificate_type"
                    name="certificate_type"
                    class="form-control {{ $errors->has('certificate_type') ? 'is-invalid' : '' }}"
                    required
                >
                    <option value="" disabled {{ old('certificate_type') ? '' : 'selected' }}>
                        Select certificate type...
                    </option>
                    @foreach ($types as $value => $label)
                        <option value="{{ $value }}" {{ old('certificate_type') === $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('certificate_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="purpose">
                    Purpose <span>*</span>
                </label>
                <input
                    id="purpose"
                    type="text"
                    name="purpose"
                    class="form-control {{ $errors->has('purpose') ? 'is-invalid' : '' }}"
                    value="{{ old('purpose') }}"
                    placeholder="e.g. For employment, For travel, For school enrollment"
                    required
                >
                @error('purpose')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-hint">Briefly state why you need this certificate.</div>
            </div>

        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Submit Request</button>
            <a href="{{ route('certificates.index') }}" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
@endsection