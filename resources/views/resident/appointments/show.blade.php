@extends('layouts.app')
@section('title', 'Appointment Details')

@push('styles')
<style>
    .back-link {
        display: inline-flex; align-items: center; gap: 6px;
        font-size: 13px; color: #64748b; text-decoration: none;
        margin-bottom: 20px; transition: color .15s;
    }
    .back-link:hover { color: #1a56a0; }
    .back-link svg { width: 15px; height: 15px; }
    .detail-card { background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; max-width: 640px; overflow: hidden; }
    .detail-card-head {
        padding: 20px 24px; border-bottom: 1px solid #f1f5f9;
        display: flex; align-items: center; justify-content: space-between;
    }
    .detail-card-head h2 { font-size: 16px; font-weight: 600; color: #0f172a; }
    .badge {
        display: inline-block; font-size: 12px; font-weight: 600;
        padding: 4px 12px; border-radius: 20px; text-transform: capitalize;
    }
    .badge-pending   { background: #fef3c7; color: #92400e; }
    .badge-confirmed { background: #ecfdf5; color: #065f46; }
    .badge-completed { background: #f1f5f9; color: #475569; }
    .badge-cancelled { background: #fef2f2; color: #991b1b; }
    .detail-body { padding: 24px; }
    .detail-row { display: flex; gap: 16px; padding: 12px 0; border-bottom: 1px solid #f8fafc; }
    .detail-row:last-child { border-bottom: none; }
    .detail-key { width: 180px; flex-shrink: 0; font-size: 13px; font-weight: 600; color: #64748b; }
    .detail-val { font-size: 13.5px; color: #1e293b; line-height: 1.6; }
    .appt-highlight {
        background: #f0f4f9; border-radius: 10px; padding: 16px 20px;
        margin-bottom: 20px; display: flex; align-items: center; gap: 16px;
    }
    .appt-highlight svg { width: 32px; height: 32px; color: #1a56a0; flex-shrink: 0; }
    .appt-date { font-family: 'Outfit', sans-serif; font-size: 20px; font-weight: 700; color: #0f172a; }
    .appt-time { font-size: 13px; color: #64748b; margin-top: 2px; }
</style>
@endpush

@section('content')
<a href="{{ route('appointments.index') }}" class="back-link">
    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
    </svg>
    Back to Appointments
</a>

<div class="detail-card">
    <div class="detail-card-head">
        <h2>{{ $appointment->getServiceLabel() }}</h2>
        <span class="badge badge-{{ $appointment->status }}">{{ $appointment->status }}</span>
    </div>

    <div class="detail-body">

        <div class="appt-highlight">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <div>
                <div class="appt-date">{{ $appointment->appointment_date->format('F d, Y') }}</div>
                <div class="appt-time">{{ $appointment->time_slot }}</div>
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-key">Full Name</div>
            <div class="detail-val">{{ $appointment->name }}</div>
        </div>
        <div class="detail-row">
            <div class="detail-key">Contact Number</div>
            <div class="detail-val">{{ $appointment->contact_number }}</div>
        </div>
        <div class="detail-row">
            <div class="detail-key">Service Type</div>
            <div class="detail-val">{{ $appointment->getServiceLabel() }}</div>
        </div>
        <div class="detail-row">
            <div class="detail-key">Appointment Date</div>
            <div class="detail-val">{{ $appointment->appointment_date->format('F d, Y') }}</div>
        </div>
        <div class="detail-row">
            <div class="detail-key">Time Slot</div>
            <div class="detail-val">{{ $appointment->time_slot }}</div>
        </div>
        @if ($appointment->notes)
        <div class="detail-row">
            <div class="detail-key">Notes</div>
            <div class="detail-val">{{ $appointment->notes }}</div>
        </div>
        @endif
        <div class="detail-row">
            <div class="detail-key">Status</div>
            <div class="detail-val">
                <span class="badge badge-{{ $appointment->status }}">{{ $appointment->status }}</span>
                @if ($appointment->status === 'pending')
                    <div style="font-size:12px; color:#94a3b8; margin-top:6px;">
                        Waiting for confirmation from the barangay.
                    </div>
                @elseif ($appointment->status === 'confirmed')
                    <div style="font-size:12px; color:#059669; margin-top:6px;">
                        Your appointment is confirmed. Please arrive on time.
                    </div>
                @elseif ($appointment->status === 'cancelled')
                    <div style="font-size:12px; color:#dc2626; margin-top:6px;">
                        This appointment was cancelled. Please book a new one.
                    </div>
                @endif
            </div>
        </div>
        <div class="detail-row">
            <div class="detail-key">Date Booked</div>
            <div class="detail-val">{{ $appointment->created_at->format('F d, Y') }}</div>
        </div>

    </div>
</div>
@endsection