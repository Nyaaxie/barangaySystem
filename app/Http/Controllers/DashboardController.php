<?php

namespace App\Http\Controllers;



use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        
      
        $user= auth()->user();
        $resident = $user->resident; 
         if (auth()->user()->isAdmin()) {
        return redirect('/admin');
    }
        $stats = [
            'certificates'          => $resident?->certificates()->count() ?? 0,
            'pending_certificates'  => $resident?->certificates()->where('status', 'pending')->count() ?? 0,
            'complaints'            => $resident?->complaints()->count() ?? 0,
            'pending_complaints'    => $resident?->complaints()->where('status', 'pending')->count() ?? 0,
            'appointments'          => $resident?->appointments()->count() ?? 0,
            'upcoming_appointments' => $resident?->appointments()
                ->where('status', 'confirmed')
                ->where('appointment_date', '>=', today())
                ->count() ?? 0,
        ];

        $recentCertificates = $resident?->certificates()
            ->latest()->take(3)->get() ?? collect();

        $recentComplaints = $resident?->complaints()
            ->latest()->take(3)->get() ?? collect();

        $upcomingAppointments = $resident?->appointments()
            ->where('appointment_date', '>=', today())
            ->where('status', '!=', 'cancelled')
            ->orderBy('appointment_date')
            ->take(3)->get() ?? collect();

        return view('resident.dashboard', compact(
            'resident',
            'stats',
            'recentCertificates',
            'recentComplaints',
            'upcomingAppointments'
        ));
    }
}