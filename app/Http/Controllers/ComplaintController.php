<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\User;
use App\Notifications\NewComplaintFiled;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class ComplaintController extends Controller
{
    public function index()
    {
        $complaints = auth()->user()->resident
            ?->complaints()
            ->latest()
            ->paginate(10) ?? collect();

        return view('resident.complaints.index', compact('complaints'));
    }

    public function create()
    {
        $types    = Complaint::TYPES;
        $statuses = Complaint::STATUSES;

        return view('resident.complaints.create', compact('types', 'statuses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'address'        => ['required', 'string', 'max:500'],
            'complaint_type' => ['required', 'in:' . implode(',', array_keys(Complaint::TYPES))],
            'description'    => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        $resident = auth()->user()->resident;

        if (! $resident) {
            return redirect()->route('dashboard')
                ->with('error', 'You must have a resident profile to submit a complaint.');
        }

        // Create complaint
        $complaint = $resident->complaints()->create([
            'name'           => $validated['name'],
            'address'        => $validated['address'],
            'complaint_type' => $validated['complaint_type'],
            'description'    => $validated['description'],
            'status'         => 'pending',
        ]);

        // Notify all admins (mail + Filament bell)
        $admins = User::where('role', 'admin')->get();

        if ($admins->isNotEmpty()) {
            Notification::send($admins, new NewComplaintFiled($complaint));
        }

        return redirect()->route('complaints.index')
            ->with('success', 'Complaint submitted successfully. The barangay will review your complaint.');
    }

    public function show(Complaint $complaint)
    {
        $this->authorizeResident($complaint);

        return view('resident.complaints.show', compact('complaint'));
    }

    private function authorizeResident(Complaint $complaint): void
    {
        $resident = auth()->user()->resident;

        abort_if(
            ! $resident || $complaint->resident_id !== $resident->id,
            403,
            'You are not authorized to view this complaint.'
        );
    }
}