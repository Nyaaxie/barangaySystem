<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = auth()->user()->resident
            ?->appointments()
            ->orderBy('appointment_date', 'desc')
            ->paginate(10) ?? collect();

        return view('resident.appointments.index', compact('appointments'));
    }

    public function create()
    {
        $services  = Appointment::SERVICES;
        $timeSlots = Appointment::TIME_SLOTS;

        return view('resident.appointments.create', compact('services', 'timeSlots'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'contact_number'   => ['required', 'string', 'max:20'],
            'service_type'     => ['required', 'in:' . implode(',', array_keys(Appointment::SERVICES))],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'time_slot'        => ['required', 'in:' . implode(',', array_keys(Appointment::TIME_SLOTS))],
            'notes'            => ['nullable', 'string', 'max:1000'],
        ]);

        $resident = auth()->user()->resident;

        if (! $resident) {
            return redirect()->route('dashboard')
                ->with('error', 'You must have a resident profile to book an appointment.');
        }

        // Check if the time slot is already taken on that date
        $conflict = Appointment::where('appointment_date', $validated['appointment_date'])
            ->where('time_slot', $validated['time_slot'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($conflict) {
            return back()->withInput()
                ->with('error', 'That time slot is already taken. Please choose another time.');
        }

        $resident->appointments()->create([
            'name'             => $validated['name'],
            'contact_number'   => $validated['contact_number'],
            'service_type'     => $validated['service_type'],
            'appointment_date' => $validated['appointment_date'],
            'time_slot'        => $validated['time_slot'],
            'notes'            => $validated['notes'] ?? null,
            'status'           => 'pending',
            
        ]);

        return redirect()->route('appointments.index')
            ->with('success', 'Appointment booked successfully. Please wait for confirmation from the barangay.');
    }

    public function show(Appointment $appointment)
    {
        $this->authorizeResident($appointment);

        return view('resident.appointments.show', compact('appointment'));
    }

    // ─── Private Helpers ──────────────────────────────────────────────────────

    private function authorizeResident(Appointment $appointment): void
    {
        $resident = auth()->user()->resident;

        abort_if(
            ! $resident || $appointment->resident_id !== $resident->id,
            403,
            'You are not authorized to view this appointment.'
        );
    }
}