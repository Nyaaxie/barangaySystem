@extends('layouts.app')
@section('title', 'Dashboard')

@push('styles')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px; margin-bottom: 28px;
    }
    .stat-card {
        background: #fff; border-radius: 12px;
        padding: 20px 22px;
        border: 1px solid #e2e8f0;
        display: flex; align-items: center; gap: 16px;
    }
    .stat-icon {
        width: 48px; height: 48px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .stat-icon svg { width: 22px; height: 22px; }
    .stat-icon.blue  { background: #e8f0fb; color: #1a56a0; }
    .stat-icon.amber { background: #fef3c7; color: #d97706; }
    .stat-icon.green { background: #ecfdf5; color: #059669; }
    .stat-icon.red   { background: #fef2f2; color: #dc2626; }
    .stat-value {
        font-family: 'Outfit', sans-serif;
        font-size: 28px; font-weight: 700; color: #0f172a; line-height: 1;
    }
    .stat-label { font-size: 12.5px; color: #64748b; margin-top: 4px; }
    .stat-sub   { font-size: 11px; color: #94a3b8; margin-top: 2px; }

    .no-resident-banner {
        background: #fef3c7; border: 1px solid #fcd34d;
        border-radius: 12px; padding: 18px 22px;
        display: flex; align-items: flex-start; gap: 14px;
        margin-bottom: 28px;
    }
    .no-resident-banner svg { width: 22px; height: 22px; color: #d97706; flex-shrink: 0; margin-top: 1px; }
    .no-resident-banner h3 { font-size: 14px; font-weight: 600; color: #92400e; margin-bottom: 3px; }
    .no-resident-banner p  { font-size: 13px; color: #b45309; }

    .panels-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
    }
    .panel {
        background: #fff; border-radius: 12px;
        border: 1px solid #e2e8f0; overflow: hidden;
    }
    .panel-head {
        padding: 16px 20px; border-bottom: 1px solid #f1f5f9;
        display: flex; align-items: center; justify-content: space-between;
    }
    .panel-head h2 { font-size: 14px; font-weight: 600; color: #0f172a; }
    .panel-head a  { font-size: 12px; color: #1a56a0; text-decoration: none; font-weight: 500; }
    .panel-head a:hover { text-decoration: underline; }
    .panel-body { padding: 8px 0; }
    .panel-item {
        display: flex; align-items: center; justify-content: space-between;
        padding: 10px 20px; border-bottom: 1px solid #f8fafc;
        font-size: 13px;
    }
    .panel-item:last-child { border-bottom: none; }
    .panel-item .item-label { color: #374151; font-weight: 500; }
    .panel-item .item-sub   { font-size: 11px; color: #94a3b8; margin-top: 2px; }
    .panel-empty {
        padding: 28px 20px; text-align: center;
        font-size: 13px; color: #94a3b8;
    }

    .badge {
        font-size: 11px; font-weight: 600; padding: 3px 9px;
        border-radius: 20px; text-transform: capitalize;
    }
    .badge-pending  { background: #fef3c7; color: #92400e; }
    .badge-approved { background: #ecfdf5; color: #065f46; }
    .badge-rejected { background: #fef2f2; color: #991b1b; }
    .badge-released { background: #e8f0fb; color: #1e40af; }
    .badge-confirmed   { background: #ecfdf5; color: #065f46; }
    .badge-completed   { background: #f1f5f9; color: #475569; }
    .badge-cancelled   { background: #fef2f2; color: #991b1b; }
    .badge-under_review{ background: #f0f9ff; color: #0369a1; }
    .badge-resolved    { background: #ecfdf5; color: #065f46; }
    .badge-dismissed   { background: #f1f5f9; color: #475569; }

    .quick-actions {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px; margin-bottom: 28px;
    }
    .quick-action {
        background: #fff; border: 1px solid #e2e8f0;
        border-radius: 12px; padding: 18px 16px;
        text-decoration: none; text-align: center;
        transition: all .15s; display: flex;
        flex-direction: column; align-items: center; gap: 8px;
    }
    .quick-action:hover { border-color: #1a56a0; background: #f0f4f9; transform: translateY(-1px); }
    .quick-action svg   { width: 24px; height: 24px; color: #1a56a0; }
    .quick-action span  { font-size: 13px; font-weight: 600; color: #374151; }
    .quick-action small { font-size: 11px; color: #94a3b8; }
</style>
@endpush

@section('content')

{{-- No resident profile warning --}}
@if (! $resident)
<div class="no-resident-banner">
    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
    </svg>
    <div>
        <h3>Resident profile not yet set up</h3>
        <p>Your account has no linked resident record. Please visit the barangay hall so staff can set up your profile before you can use the services.</p>
    </div>
</div>
@endif

{{-- Notifications Section --}}
@if(auth()->user()->unreadNotifications->count() > 0)
    <div class="mb-6">
        <h3 class="font-semibold text-gray-700 mb-3">🔔 Notifications</h3>
        <div class="space-y-2">
            @foreach(auth()->user()->unreadNotifications as $notification)
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 flex justify-between items-center">
                    <div>
                        <p class="text-sm font-medium text-blue-800">
                            {{ $notification->data['message'] }}
                        </p>
                        <p class="text-xs text-blue-500 mt-1">
                            {{ $notification->created_at->diffForHumans() }}
                        </p>
                    </div>
                    {{-- Mark as read --}}
                    <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="text-xs text-blue-400 hover:text-blue-600">
                            Mark as read
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
@endif

{{-- Stats --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <div>
            <div class="stat-value">{{ $stats['certificates'] }}</div>
            <div class="stat-label">Certificates</div>
            <div class="stat-sub">{{ $stats['pending_certificates'] }} pending</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>
        <div>
            <div class="stat-value">{{ $stats['complaints'] }}</div>
            <div class="stat-label">Complaints</div>
            <div class="stat-sub">{{ $stats['pending_complaints'] }} pending</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </div>
        <div>
            <div class="stat-value">{{ $stats['appointments'] }}</div>
            <div class="stat-label">Appointments</div>
            <div class="stat-sub">{{ $stats['upcoming_appointments'] }} upcoming</div>
        </div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="quick-actions">
    <a href="{{ route('certificates.create') }}" class="quick-action">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M12 4v16m8-8H4"/>
        </svg>
        <span>Request Certificate</span>
        <small>Clearance, Residency & more</small>
    </a>
    <a href="{{ route('complaints.create') }}" class="quick-action">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M12 4v16m8-8H4"/>
        </svg>
        <span>File a Complaint</span>
        <small>Report an issue</small>
    </a>
    <a href="{{ route('appointments.create') }}" class="quick-action">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M12 4v16m8-8H4"/>
        </svg>
        <span>Book Appointment</span>
        <small>Schedule a visit</small>
    </a>
</div>

{{-- Recent Activity Panels --}}
<div class="panels-grid">

    {{-- Recent Certificates --}}
    <div class="panel">
        <div class="panel-head">
            <h2>Recent Certificates</h2>
            <a href="{{ route('certificates.index') }}">View all</a>
        </div>
        <div class="panel-body">
            @forelse ($recentCertificates as $cert)
            <div class="panel-item">
                <div>
                    <div class="item-label">{{ $cert->getTypeLabel() }}</div>
                    <div class="item-sub">{{ $cert->created_at->format('M d, Y') }}</div>
                </div>
                <span class="badge badge-{{ $cert->status }}">{{ $cert->status }}</span>
            </div>
            @empty
            <div class="panel-empty">No certificate requests yet.</div>
            @endforelse
        </div>
    </div>

    {{-- Recent Complaints --}}
    <div class="panel">
        <div class="panel-head">
            <h2>Recent Complaints</h2>
            <a href="{{ route('complaints.index') }}">View all</a>
        </div>
        <div class="panel-body">
            @forelse ($recentComplaints as $complaint)
            <div class="panel-item">
                <div>
                    <div class="item-label">{{ $complaint->getTypeLabel() }}</div>
                    <div class="item-sub">{{ $complaint->created_at->format('M d, Y') }}</div>
                </div>
                <span class="badge badge-{{ $complaint->status }}">{{ $complaint->status }}</span>
            </div>
            @empty
            <div class="panel-empty">No complaints filed yet.</div>
            @endforelse
        </div>
    </div>

    {{-- Upcoming Appointments --}}
    <div class="panel">
        <div class="panel-head">
            <h2>Upcoming Appointments</h2>
            <a href="{{ route('appointments.index') }}">View all</a>
        </div>
        <div class="panel-body">
            @forelse ($upcomingAppointments as $appt)
            <div class="panel-item">
                <div>
                    <div class="item-label">{{ $appt->getServiceLabel() }}</div>
                    <div class="item-sub">
                        {{ $appt->appointment_date->format('M d, Y') }} · {{ $appt->time_slot }}
                    </div>
                </div>
                <span class="badge badge-{{ $appt->status }}">{{ $appt->status }}</span>
            </div>
            @empty
            <div class="panel-empty">No upcoming appointments.</div>
            @endforelse
        </div>
    </div>

</div>
@endsection