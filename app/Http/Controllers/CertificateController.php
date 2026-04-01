<?php

namespace App\Http\Controllers;


use App\Models\User;
use App\Models\Certificate;
use Illuminate\Http\Request;
use App\Notifications\NewCertificateRequest;
use Illuminate\Support\Facades\Notification;


class CertificateController extends Controller
{
    public function index()
    {
        $certificates = auth()->user()->resident
            ?->certificates()
            ->latest()
            ->paginate(10) ?? collect();

        return view('resident.certificates.index', compact('certificates'));
    }

    public function create()
    {
        $types    = Certificate::TYPES;
        $statuses = Certificate::STATUSES;

        return view('resident.certificates.create', compact('types', 'statuses'));
    }

    public function store(Request $request)
    {
        // 1. Validate the input
        $validated = $request->validate([
            'certificate_type' => ['required', 'in:' . implode(',', array_keys(Certificate::TYPES))],
            'purpose'          => ['required', 'string', 'max:255'],
        ]);

        $resident = auth()->user()->resident;

        // 2. Check if resident profile exists
        if (! $resident) {
            return redirect()->route('dashboard')
                ->with('error', 'You must have a resident profile to request a certificate.');
        }

        // 3. Create the certificate record
        $certificate = $resident->certificates()->create([
            'certificate_type' => $validated['certificate_type'],
            'purpose'          => $validated['purpose'],
            'status'           => 'pending',
        ]);

        // 4. Notify Admins
        // Change 'admin' to 'super_admin' or whatever your actual role name is
        $admins = User::where('role', 'admin')->get();

        if ($admins->isNotEmpty()) {
            Notification::send($admins, new NewCertificateRequest($certificate));
        }

        return redirect()->route('certificates.index')
            ->with('success', 'Certificate request submitted successfully. Please wait for admin approval.');
    }

    public function show(Certificate $certificate)
    {
        $this->authorizeResident($certificate);

        return view('resident.certificates.show', compact('certificate'));
    }

    // ─── Private Helpers ──────────────────────────────────────────────────────

    /**
     * Ensure the logged-in user owns the certificate request.
     */
    private function authorizeResident(Certificate $certificate): void
    {
        $resident = auth()->user()->resident;

        abort_if(
            ! $resident || $certificate->resident_id !== $resident->id,
            403,
            'You are not authorized to view this certificate.'
        );
    }
}