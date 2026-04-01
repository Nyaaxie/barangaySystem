<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'resident_id',
        'name',
        'address',
        'complaint_type',
        'description',
        'status',
    ];

    // ─── Constants ────────────────────────────────────────────────────────────

    const TYPES = [
        'noise_disturbance'   => 'Noise Disturbance',
        'property_dispute'    => 'Property Dispute',
        'physical_altercation'=> 'Physical Altercation',
        'theft'               => 'Theft',
        'vandalism'           => 'Vandalism',
        'environmental'       => 'Environmental',
        'other'               => 'Other',
    ];

    const STATUSES = [
        'pending'      => 'Pending',
        'under_review' => 'Under Review',
        'resolved'     => 'Resolved',
        'dismissed'    => 'Dismissed',
    ];

    // ─── Accessors ────────────────────────────────────────────────────────────

    public function getTypeLabel(): string
    {
        return self::TYPES[$this->complaint_type] ?? $this->complaint_type;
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