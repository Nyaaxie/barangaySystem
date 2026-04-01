<?php

namespace App\Filament\Widgets;

use App\Models\Resident;
use App\Models\Certificate;
use App\Models\Complaint;
use App\Models\Appointment;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $pendingCerts        = Certificate::where('status', 'pending')->count();
        $pendingComplaints   = Complaint::where('status', 'pending')->count();
        $todayAppointments   = Appointment::whereDate('appointment_date', today())->count();
        $pendingAppointments = Appointment::where('status', 'pending')->count();

        return [
            Stat::make('Total Residents', Resident::count())
                ->description('Registered in the barangay')
                ->descriptionIcon('heroicon-o-users')
                ->color('info')
                ->chart(
                    Resident::selectRaw('COUNT(*) as count')
                        ->groupBy('created_at')
                        ->orderBy('created_at')
                        ->limit(7)
                        ->pluck('count')
                        ->toArray()
                ),

            Stat::make('Pending Certificates', $pendingCerts)
                ->description('Awaiting approval')
                ->descriptionIcon('heroicon-o-document-text')
                ->color($pendingCerts > 0 ? 'warning' : 'success'),

            Stat::make('Pending Complaints', $pendingComplaints)
                ->description('Needs attention')
                ->descriptionIcon('heroicon-o-megaphone')
                ->color($pendingComplaints > 0 ? 'danger' : 'success'),

            Stat::make("Today's Appointments", $todayAppointments)
                ->description("{$pendingAppointments} appointment(s) still pending")
                ->descriptionIcon('heroicon-o-calendar-days')
                ->color('primary'),
        ];
    }
}