@extends('layouts.app')
@section('title', 'Certificate Details')

@push('styles')
<style>
    .back-link {
        display: inline-flex; align-items: center; gap: 6px;
        font-size: 13px; color: #64748b; text-decoration: none;
        margin-bottom: 20px; transition: color .15s;
    }
    .back-link:hover { color: #1a56a0; }
    .back-link svg { width: 15px; height: 15px; }
    .detail-card {
        background: #fff; border-radius: 12px;
        border: 1px solid #e2e8f0; max-width: 640px; overflow: hidden;
    }
    .detail-card-head {
        padding: 20px 24px;
        border-bottom: 1px solid #f1f5f9;
        display: flex; align-items: center; justify-content: space-between;
    }
    .detail-card-head h2 { font-size: 16px; font-weight: 600; color: #0f172a; }
    .badge {
        display: inline-block; font-size: 12px; font-weight: 600;
        padding: 4px 12px; border-radius: 20px; text-transform: capitalize;
    }
    .badge-pending  { background: #fef3c7; color: #92400e; }
    .badge-approved { background: #ecfdf5; color: #065f46; }
    .badge-rejected { background: #fef2f2; color: #991b1b; }
    .badge-released { background: #e8f0fb; color: #1e40af; }
    .detail-body { padding: 24px; }
    .detail-row {
        display: flex; gap: 16px;
        padding: 12px 0; border-bottom: 1px solid #f8fafc;
    }
    .detail-row:last-child { border-bottom: none; }
    .detail-key {
        width: 180px; flex-shrink: 0;
        font-size: 13px; font-weight: 600; color: #64748b;
    }
    .detail-val { font-size: 13.5px; color: #1e293b; }
    .status-timeline {
        margin-top: 24px; padding: 18px;
        background: #f8fafc; border-radius: 10px;
        border: 1px solid #f1f5f9;
    }
    .status-timeline h3 {
        font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 14px;
    }
    .timeline-step {
        display: flex; align-items: flex-start; gap: 12px; margin-bottom: 12px;
    }
    .timeline-step:last-child { margin-bottom: 0; }
    .t-dot {
        width: 20px; height: 20px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0; margin-top: 1px;
    }
    .t-dot.done { background: #ecfdf5; }
    .t-dot.done svg { width: 12px; height: 12px; color: #059669; }
    .t-dot.active { background: #fef3c7; }
    .t-dot.active svg { width: 12px; height: 12px; color: #d97706; }
    .t-dot.waiting { background: #f1f5f9; }
    .t-dot.waiting svg { width: 12px; height: 12px; color: #94a3b8; }
    .t-label { font-size: 13px; font-weight: 500; color: #374151; }
    .t-sub   { font-size: 11.5px; color: #94a3b8; margin-top: 1px; }
</style>
@endpush

@section('content')
<a href="{{ route('certificates.index') }}" class="back-link">
    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
    </svg>
    Back to Certificates
</a>

<div class="detail-card">
    <div class="detail-card-head">
        <h2>{{ $certificate->getTypeLabel() }}</h2>
        <span class="badge badge-{{ $certificate->status }}">{{ $certificate->status }}</span>
    </div>

    <div class="detail-body">
        <div class="detail-row">
            <div class="detail-key">Certificate Type</div>
            <div class="detail-val">{{ $certificate->getTypeLabel() }}</div>
        </div>
        <div class="detail-row">
            <div class="detail-key">Purpose</div>
            <div class="detail-val">{{ $certificate->purpose }}</div>
        </div>
        <div class="detail-row">
            <div class="detail-key">Date Requested</div>
            <div class="detail-val">{{ $certificate->created_at->format('F d, Y') }}</div>
        </div>
        <div class="detail-row">
            <div class="detail-key">Date Issued</div>
            <div class="detail-val">
                {{ $certificate->date_issued ? $certificate->date_issued->format('F d, Y') : 'Not yet issued' }}
            </div>
        </div>
        <div class="detail-row">
            <div class="detail-key">Issued By</div>
            <div class="detail-val">{{ $certificate->issued_by ?? 'Pending' }}</div>
        </div>
        <div class="detail-row">
            <div class="detail-key">Status</div>
            <div class="detail-val">
                <span class="badge badge-{{ $certificate->status }}">{{ $certificate->status }}</span>
            </div>
        </div>

        {{-- Status Timeline --}}
        <div class="status-timeline">
            <h3>Request Progress</h3>

            @php
                $steps = [
                    'pending'  => ['Submitted', 'Your request has been submitted'],
                    'approved' => ['Approved', 'Approved by barangay staff'],
                    'released' => ['Released', 'Certificate is ready for pickup'],
                ];
                $order = ['pending', 'approved', 'released'];
                $currentIndex = array_search($certificate->status, $order);
                if ($certificate->status === 'rejected') $currentIndex = -1;
            @endphp

            @if ($certificate->status === 'rejected')
            <div class="timeline-step">
                <div class="t-dot" style="background:#fef2f2;">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
                <div>
                    <div class="t-label" style="color:#991b1b;">Request Rejected</div>
                    <div class="t-sub">Please visit the barangay hall for more information.</div>
                </div>
            </div>
            @else
                @foreach ($order as $i => $step)
                @php
                    $isDone   = $i <= $currentIndex;
                    $isActive = $i === $currentIndex;
                    $dotClass = $isDone ? 'done' : ($isActive ? 'active' : 'waiting');
                @endphp
                <div class="timeline-step">
                    <div class="t-dot {{ $dotClass }}">
                        @if ($isDone)
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        @else
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <circle cx="12" cy="12" r="4"/>
                        </svg>
                        @endif
                    </div>
                    <div>
                        <div class="t-label">{{ $steps[$step][0] }}</div>
                        <div class="t-sub">{{ $steps[$step][1] }}</div>
                    </div>
                </div>
                @endforeach
            @endif
        </div>
    </div>
</div>
@endsection