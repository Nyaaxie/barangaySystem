<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'resident_id',
        'certificate_type',
        'purpose',
        'date_issued',
        'issued_by',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'date_issued' => 'date',
        ];
    }

    // ─── Constants ────────────────────────────────────────────────────────────

    const TYPES = [
        'barangay_clearance'         => 'Barangay Clearance',
        'certificate_of_residency'   => 'Certificate of Residency',
        'certificate_of_indigency'   => 'Certificate of Indigency',
        'business_clearance'         => 'Business Clearance',
        'other'                      => 'Other',
    ];

    const STATUSES = [
        'pending'  => 'Pending',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
        'released' => 'Released',
    ];

    // ─── Accessors ────────────────────────────────────────────────────────────

    public function getTypeLabel(): string
    {
        return self::TYPES[$this->certificate_type] ?? $this->certificate_type;
    }

    public function getStatusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    // ─── Relationships ────────────────────────────────────────────────────────

    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }
}