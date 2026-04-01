@extends('layouts.app')
@section('title', 'My Certificates')

@push('styles')
<style>
    .page-header {
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: 24px;
    }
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

    .table-card {
        background: #fff; border-radius: 12px;
        border: 1px solid #e2e8f0; overflow: hidden;
    }
    .table-toolbar {
        padding: 14px 20px; border-bottom: 1px solid #f1f5f9;
        display: flex; align-items: center; gap: 10px;
    }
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
    tbody td {
        padding: 13px 20px; font-size: 13.5px; color: #374151;
        border-bottom: 1px solid #f8fafc;
    }
    tbody tr:last-child td { border-bottom: none; }
    tbody tr:hover td { background: #fafbfc; }
    .badge {
        display: inline-block; font-size: 11px; font-weight: 600;
        padding: 3px 10px; border-radius: 20px; text-transform: capitalize;
    }
    .badge-pending  { background: #fef3c7; color: #92400e; }
    .badge-approved { background: #ecfdf5; color: #065f46; }
    .badge-rejected { background: #fef2f2; color: #991b1b; }
    .badge-released { background: #e8f0fb; color: #1e40af; }
    .action-link {
        font-size: 13px; color: #1a56a0; text-decoration: none; font-weight: 500;
    }
    .action-link:hover { text-decoration: underline; }
    .empty-state {
        padding: 56px 20px; text-align: center;
    }
    .empty-state svg { width: 48px; height: 48px; color: #cbd5e1; margin: 0 auto 14px; display: block; }
    .empty-state h3 { font-size: 15px; font-weight: 600; color: #64748b; margin-bottom: 6px; }
    .empty-state p  { font-size: 13px; color: #94a3b8; margin-bottom: 20px; }
</style>
@endpush



@section('content')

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

<div class="page-header">
    <div>
        <h1>My Certificates</h1>
        <p>Track all your certificate requests</p>
    </div>
    <a href="{{ route('certificates.create') }}" class="btn btn-primary">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        New Request
    </a>
</div>



<div class="table-card">
    @if ($certificates->count())
    <div class="table-toolbar">
        <input type="text" class="search-input" placeholder="Search certificates..." id="searchInput">
    </div>
    <table id="certsTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Certificate Type</th>
                <th>Purpose</th>
                <th>Date Requested</th>
                <th>Date Issued</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($certificates as $cert)
            <tr>
                <td style="color:#94a3b8;">{{ $loop->iteration }}</td>
                <td style="font-weight:500;">{{ $cert->getTypeLabel() }}</td>
                <td style="color:#64748b;">{{ $cert->purpose }}</td>
                <td style="color:#64748b;">{{ $cert->created_at->format('M d, Y') }}</td>
                <td style="color:#64748b;">
                    {{ $cert->date_issued ? $cert->date_issued->format('M d, Y') : '—' }}
                </td>
                <td><span class="badge badge-{{ $cert->status }}">{{ $cert->status }}</span></td>
                <td>
                    <a href="{{ route('certificates.show', $cert) }}" class="action-link">View</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div style="padding: 14px 20px; border-top: 1px solid #f1f5f9;">
        {{ $certificates->links() }}
    </div>
    @else
    <div class="empty-state">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        <h3>No certificate requests yet</h3>
        <p>Request your first barangay certificate below.</p>
        <a href="{{ route('certificates.create') }}" class="btn btn-primary">Request a Certificate</a>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.getElementById('searchInput')?.addEventListener('input', function () {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#certsTable tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});
</script>
@endpush