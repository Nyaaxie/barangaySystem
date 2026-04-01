@extends('layouts.app')
@section('title', 'My Appointments')

@push('styles')
<style>
    .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }
    .page-header h1 { font-family: 'Outfit', sans-serif; font-size: 22px; font-weight: 700; color: #0f172a; }
    .page-header p  { font-size: 13px; color: #64748b; margin-top: 2px; }
    .btn {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 9px 18px; border-radius: 8px; font-size: 13.5px;
        font-weight: 600; font-family: inherit; cursor: pointer;
        text-decoration: none; border: none; transition: all .15s;
    }
    .btn-primary { background: #1a56a0; color: #fff; }
    .btn-primary:hover { background: #0f3460; }
    .btn svg { width: 16px; height: 16px; }
    .table-card { background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; }
    .table-toolbar { padding: 14px 20px; border-bottom: 1px solid #f1f5f9; }
    .search-input {
        padding: 8px 12px; border: 1.5px solid #e2e8f0;
        border-radius: 7px; font-size: 13px; font-family: inherit;
        outline: none; width: 240px; transition: border-color .15s;
    }
    .search-input:focus { border-color: #1a56a0; }
    table { width: 100%; border-collapse: collapse; }
    thead th {
        padding: 11px 20px; text-align: left;
        font-size: 11.5px; font-weight: 600; letter-spacing: .04em;
        text-transform: uppercase; color: #94a3b8;
        background: #f8fafc; border-bottom: 1px solid #f1f5f9;
    }
    tbody td { padding: 13px 20px; font-size: 13.5px; color: #374151; border-bottom: 1px solid #f8fafc; }
    tbody tr:last-child td { border-bottom: none; }
    tbody tr:hover td { background: #fafbfc; }
    .badge {
        display: inline-block; font-size: 11px; font-weight: 600;
        padding: 3px 10px; border-radius: 20px; text-transform: capitalize;
    }
    .badge-pending   { background: #fef3c7; color: #92400e; }
    .badge-confirmed { background: #ecfdf5; color: #065f46; }
    .badge-completed { background: #f1f5f9; color: #475569; }
    .badge-cancelled { background: #fef2f2; color: #991b1b; }
    .action-link { font-size: 13px; color: #1a56a0; text-decoration: none; font-weight: 500; }
    .action-link:hover { text-decoration: underline; }
    .empty-state { padding: 56px 20px; text-align: center; }
    .empty-state svg { width: 48px; height: 48px; color: #cbd5e1; margin: 0 auto 14px; display: block; }
    .empty-state h3 { font-size: 15px; font-weight: 600; color: #64748b; margin-bottom: 6px; }
    .empty-state p  { font-size: 13px; color: #94a3b8; margin-bottom: 20px; }
    .date-cell { font-weight: 500; color: #1e293b; }
    .time-cell { font-size: 12px; color: #64748b; margin-top: 2px; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <h1>My Appointments</h1>
        <p>Manage your scheduled barangay appointments</p>
    </div>
    <a href="{{ route('appointments.create') }}" class="btn btn-primary">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        Book Appointment
    </a>
</div>

<div class="table-card">
    @if ($appointments->count())
    <div class="table-toolbar">
        <input type="text" class="search-input" placeholder="Search appointments..." id="searchInput">
    </div>
    <table id="apptsTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Service</th>
                <th>Date & Time</th>
                <th>Contact</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($appointments as $appt)
            <tr>
                <td style="color:#94a3b8;">{{ $loop->iteration }}</td>
                <td style="font-weight:500;">{{ $appt->getServiceLabel() }}</td>
                <td>
                    <div class="date-cell">{{ $appt->appointment_date->format('M d, Y') }}</div>
                    <div class="time-cell">{{ $appt->time_slot }}</div>
                </td>
                <td style="color:#64748b;">{{ $appt->contact_number }}</td>
                <td><span class="badge badge-{{ $appt->status }}">{{ $appt->status }}</span></td>
                <td>
                    <a href="{{ route('appointments.show', $appt) }}" class="action-link">View</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div style="padding: 14px 20px; border-top: 1px solid #f1f5f9;">
        {{ $appointments->links() }}
    </div>
    @else
    <div class="empty-state">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <h3>No appointments booked yet</h3>
        <p>Schedule a visit to the barangay hall.</p>
        <a href="{{ route('appointments.create') }}" class="btn btn-primary">Book an Appointment</a>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.getElementById('searchInput')?.addEventListener('input', function () {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#apptsTable tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});
</script>
@endpush