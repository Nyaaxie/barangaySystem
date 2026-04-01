<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AppointmentResource\Pages;
use App\Models\Appointment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;

class AppointmentResource extends Resource
{
    protected static ?string $model = Appointment::class;
protected static ?string $navigationGroup = 'Schedules';

protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationLabel = 'Appointments';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Section::make('Resident')
                    ->schema([
                        Forms\Components\Select::make('resident_id')
                            ->label('Select Resident')
                            ->relationship('resident', 'last_name')
                            ->getOptionLabelFromRecordUsing(
                                fn ($record) => "{$record->first_name} {$record->last_name}"
                            )
                            ->searchable()
                            ->preload()
                            ->required(),
                    ]),

                Forms\Components\Section::make('Appointment Details')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Contact Name')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('contact_number')
                            ->label('Contact Number')
                            ->tel()
                            ->required()
                            ->maxLength(11),

                        Forms\Components\Select::make('service_type')
                            ->label('Service Type')
                            ->required()
                            ->native(false)
                            ->options([
                                'barangay_clearance'         => 'Barangay Clearance',
                                'certification_of_indigency' => 'Certificate of Indigency',
                                'certification_of_residency' => 'Certificate of Residency',
                                'complaint_filing'           => 'Complaint Filing',
                                'business_permit'            => 'Business Permit',
                                'other'                      => 'Other',
                            ]),

                        Forms\Components\Select::make('status')
                            ->required()
                            ->native(false)
                            ->options([
                                'pending'   => 'Pending',
                                'approved'  => 'Approved',
                                'completed' => 'Completed',
                                'cancelled' => 'Cancelled',
                            ])
                            ->default('pending'),

                        Forms\Components\DatePicker::make('appointment_date')
                            ->label('Appointment Date')
                            ->required()
                            ->minDate(now()),

                        Forms\Components\Select::make('time_slot')
                            ->label('Time Slot')
                            ->required()
                            ->native(false)
                            ->options([
                                '08:00' => '8:00 AM',
                                '09:00' => '9:00 AM',
                                '10:00' => '10:00 AM',
                                '11:00' => '11:00 AM',
                                '13:00' => '1:00 PM',
                                '14:00' => '2:00 PM',
                                '15:00' => '3:00 PM',
                                '16:00' => '4:00 PM',
                            ]),

                        Forms\Components\Textarea::make('notes')
                            ->label('Additional Notes')
                            ->nullable()
                            ->rows(3)
                            ->columnSpanFull(),

                    ])->columns(2),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('resident.last_name')
                    ->label('Last Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('resident.first_name')
                    ->label('First Name')
                    ->searchable(),

                TextColumn::make('service_type')
                    ->label('Service')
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
                    ->date('M d, Y')
                    ->sortable(),

                TextColumn::make('time_slot')
                    ->label('Time')
                    ->formatStateUsing(fn ($state) => match ($state) {
                        '08:00' => '8:00 AM',
                        '09:00' => '9:00 AM',
                        '10:00' => '10:00 AM',
                        '11:00' => '11:00 AM',
                        '13:00' => '1:00 PM',
                        '14:00' => '2:00 PM',
                        '15:00' => '3:00 PM',
                        '16:00' => '4:00 PM',
                        default => $state,
                    }),

                TextColumn::make('contact_number')
                    ->label('Contact No.')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending'   => 'warning',
                        'approved'  => 'info',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default     => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => ucfirst($state)),

                TextColumn::make('created_at')
                    ->label('Requested On')
                    ->dateTime('M d, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('appointment_date', 'asc')
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending'   => 'Pending',
                        'approved'  => 'Approved',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ]),

                SelectFilter::make('service_type')
                    ->label('Service')
                    ->options([
                        'barangay_clearance'         => 'Barangay Clearance',
                        'certification_of_indigency' => 'Certificate of Indigency',
                        'certification_of_residency' => 'Certificate of Residency',
                        'complaint_filing'           => 'Complaint Filing',
                        'business_permit'            => 'Business Permit',
                        'other'                      => 'Other',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListAppointments::route('/'),
            'create' => Pages\CreateAppointment::route('/create'),
            'edit'   => Pages\EditAppointment::route('/{record}/edit'),
        ];
    }
}