<?php
namespace App\Filament\Widgets;

use App\Models\Appointment;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestAppointmentsWidget extends BaseWidget
{
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';
    protected static ?string $heading = 'Upcoming Appointments';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Appointment::query()
                    ->whereDate('appointment_date', '>=', today())
                    ->where('status', '!=', 'cancelled')
                    ->orderBy('appointment_date')
                    ->limit(5)
            )
            ->columns([
                TextColumn::make('resident.first_name')
                    ->label('Resident')
                    ->formatStateUsing(fn ($state, $record) =>
                        $record->resident
                            ? "{$record->resident->first_name} {$record->resident->last_name}"
                            : $record->name
                    ),

                TextColumn::make('service_type')
                    ->badge()
                    ->color('info')
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'barangay_clearance'         => 'Barangay Clearance',
                        'certification_of_indigency' => 'Certificate of Indigency',
                        'certification_of_residency' => 'Certificate of Residency',
                        'complaint_filing'           => 'Complaint Filing',
                        'business_permit'            => 'Business Permit',
                        default                      => ucfirst($state),
                    }),

                TextColumn::make('appointment_date')
                    ->label('Date')
                    ->date('M d, Y'),

                TextColumn::make('time_slot')
                    ->label('Time')
                    ->formatStateUsing(fn ($state) => match ($state) {
                        '08:00' => '8:00 AM', '09:00' => '9:00 AM',
                        '10:00' => '10:00 AM', '11:00' => '11:00 AM',
                        '13:00' => '1:00 PM',  '14:00' => '2:00 PM',
                        '15:00' => '3:00 PM',  '16:00' => '4:00 PM',
                        default => $state,
                    }),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'pending'   => 'warning',
                        'approved'  => 'info',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default     => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => ucfirst($state)),
            ]);
    }
}