@extends('layouts.app')
@section('title', 'Complaint Details')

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
        padding: 4px 12px; border-radius: 20px;
    }
    .badge-pending      { background: #fef3c7; color: #92400e; }
    .badge-under_review { background: #f0f9ff; color: #0369a1; }
    .badge-resolved     { background: #ecfdf5; color: #065f46; }
    .badge-dismissed    { background: #f1f5f9; color: #475569; }
    .detail-body { padding: 24px; }
    .detail-row {
        display: flex; gap: 16px;
        padding: 12px 0; border-bottom: 1px solid #f8fafc;
    }
    .detail-row:last-child { border-bottom: none; }
    .detail-key { width: 180px; flex-shrink: 0; font-size: 13px; font-weight: 600; color: #64748b; }
    .detail-val { font-size: 13.5px; color: #1e293b; line-height: 1.6; }
</style>
@endpush

@section('content')
<a href="{{ route('complaints.index') }}" class="back-link">
    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
    </svg>
    Back to Complaints
</a>

<div class="detail-card">
    <div class="detail-card-head">
        <h2>{{ $complaint->getTypeLabel() }}</h2>
        <span class="badge badge-{{ $complaint->status }}">
            {{ str_replace('_', ' ', $complaint->status) }}
        </span>
    </div>

    <div class="detail-body">
        <div class="detail-row">
            <div class="detail-key">Complainant</div>
            <div class="detail-val">{{ $complaint->name }}</div>
        </div>
        <div class="detail-row">
            <div class="detail-key">Complaint Type</div>
            <div class="detail-val">{{ $complaint->getTypeLabel() }}</div>
        </div>
        <div class="detail-row">
            <div class="detail-key">Address / Location</div>
            <div class="detail-val">{{ $complaint->address }}</div>
        </div>
        <div class="detail-row">
            <div class="detail-key">Description</div>
            <div class="detail-val">{{ $complaint->description }}</div>
        </div>
        <div class="detail-row">
            <div class="detail-key">Date Filed</div>
            <div class="detail-val">{{ $complaint->created_at->format('F d, Y') }}</div>
        </div>
        <div class="detail-row">
            <div class="detail-key">Last Updated</div>
            <div class="detail-val">{{ $complaint->updated_at->format('F d, Y') }}</div>
        </div>
        <div class="detail-row">
            <div class="detail-key">Status</div>
            <div class="detail-val">
                <span class="badge badge-{{ $complaint->status }}">
                    {{ str_replace('_', ' ', $complaint->status) }}
                </span>
                @if ($complaint->status === 'pending')
                    <div style="font-size:12px; color:#94a3b8; margin-top:6px;">
                        Your complaint is awaiting review by the barangay staff.
                    </div>
                @elseif ($complaint->status === 'under_review')
                    <div style="font-size:12px; color:#0369a1; margin-top:6px;">
                        The barangay is currently reviewing your complaint.
                    </div>
                @elseif ($complaint->status === 'resolved')
                    <div style="font-size:12px; color:#059669; margin-top:6px;">
                        Your complaint has been resolved.
                    </div>
                @elseif ($complaint->status === 'dismissed')
                    <div style="font-size:12px; color:#64748b; margin-top:6px;">
                        Your complaint has been dismissed. Visit the barangay hall for more details.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection