@extends('layouts.app')
@section('title', 'Book Appointment')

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
    textarea.form-control { resize: vertical; min-height: 100px; }
    .invalid-feedback { font-size: 12px; color: #ef4444; margin-top: 5px; }
    .form-hint { font-size: 12px; color: #94a3b8; margin-top: 5px; }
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
    .office-hours {
        background: #f0f4f9; border-radius: 8px; padding: 12px 16px;
        font-size: 12.5px; color: #475569; line-height: 1.6;
        border-left: 3px solid #1a56a0; margin-bottom: 20px;
    }
</style>
@endpush

@section('content')
<a href="{{ route('appointments.index') }}" class="back-link">
    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
    </svg>
    Back to Appointments
</a>

<div class="page-header">
    <h1>Book an Appointment</h1>
    <p>Schedule a visit to the barangay hall</p>
</div>

<div class="form-card">
    <div class="form-card-head">
        <h2>Appointment Form</h2>
        <p>Please select your preferred date and time slot.</p>
    </div>

    <form method="POST" action="{{ route('appointments.store') }}">
        @csrf
        <div class="form-card-body">

            <div class="office-hours">
                <strong>Office Hours:</strong> Monday to Friday, 8:00 AM – 5:00 PM (Lunch break: 12:00 PM – 1:00 PM)
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="name">Full Name <span>*</span></label>
                    <input
                        id="name" type="text" name="name"
                        class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                        value="{{ old('name', auth()->user()->name) }}"
                        required
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="contact_number">Contact Number <span>*</span></label>
                    <input
                        id="contact_number" type="text" name="contact_number" 
                        class="form-control {{ $errors->has('contact_number') ? 'is-invalid' : '' }}"
                        value="{{ old('contact_number') }}"
                        maxlength="11" required placeholder="09XX-XXX-XXXX"
                    >
                    @error('contact_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="service_type">Service Type <span>*</span></label>
                <select
                    id="service_type" name="service_type"
                    class="form-control {{ $errors->has('service_type') ? 'is-invalid' : '' }}"
                    required
                >
                    <option value="" disabled {{ old('service_type') ? '' : 'selected' }}>
                        Select a service...
                    </option>
                    @foreach ($services as $value => $label)
                        <option value="{{ $value }}" {{ old('service_type') === $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('service_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="appointment_date">Preferred Date <span>*</span></label>
                    <input
                        id="appointment_date" type="date" name="appointment_date"
                        class="form-control {{ $errors->has('appointment_date') ? 'is-invalid' : '' }}"
                        value="{{ old('appointment_date') }}"
                        min="{{ today()->toDateString() }}"
                        required
                    >
                    @error('appointment_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="time_slot">Preferred Time <span>*</span></label>
                    <select
                        id="time_slot" name="time_slot"
                        class="form-control {{ $errors->has('time_slot') ? 'is-invalid' : '' }}"
                        required
                    >
                        <option value="" disabled {{ old('time_slot') ? '' : 'selected' }}>
                            Select time slot...
                        </option>
                        @foreach ($timeSlots as $value => $label)
                            <option value="{{ $value }}" {{ old('time_slot') === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('time_slot')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-hint">Some slots may already be taken.</div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="notes">Additional Notes</label>
                <textarea
                    id="notes" name="notes"
                    class="form-control {{ $errors->has('notes') ? 'is-invalid' : '' }}"
                    placeholder="Any additional information the barangay should know..."
                >{{ old('notes') }}</textarea>
                @error('notes')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Book Appointment</button>
            <a href="{{ route('appointments.index') }}" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
@endsection