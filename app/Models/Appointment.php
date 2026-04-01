<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'resident_id',
        'name',
        'contact_number',
        'service_type',
        'appointment_date',
        'time_slot',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
        ];
    }

    // ─── Constants ────────────────────────────────────────────────────────────

    const SERVICES = [
        'certificate_request'  => 'Certificate Request',
        'complaint_follow_up'  => 'Complaint Follow-up',
        'business_permit'      => 'Business Permit',
        'medical_assistance'   => 'Medical Assistance',
        'legal_assistance'     => 'Legal Assistance',
        'other'                => 'Other',
    ];

    const TIME_SLOTS = [
        '08:00 AM' => '08:00 AM',
        '09:00 AM' => '09:00 AM',
        '10:00 AM' => '10:00 AM',
        '11:00 AM' => '11:00 AM',
        '01:00 PM' => '01:00 PM',
        '02:00 PM' => '02:00 PM',
        '03:00 PM' => '03:00 PM',
        '04:00 PM' => '04:00 PM',
    ];

    const STATUSES = [
        'pending'   => 'Pending',
        'confirmed' => 'Confirmed',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];

    // ─── Accessors ────────────────────────────────────────────────────────────

    public function getServiceLabel(): string
    {
        return self::SERVICES[$this->service_type] ?? $this->service_type;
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