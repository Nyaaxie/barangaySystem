<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ComplaintResource\Pages;
use App\Models\Complaint;
use App\Notifications\ComplaintStatusUpdated;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Notifications\Notification as FilamentNotification;

class ComplaintResource extends Resource
{
    protected static ?string $model = Complaint::class;
    protected static ?string $navigationGroup = 'Public Safety';
    protected static ?string $navigationIcon = 'heroicon-o-megaphone';
    protected static ?string $navigationLabel = 'Complaints';
    protected static ?int $navigationSort = 3;

    // ─── Form ─────────────────────────────────────────────────────────────────

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Complainant Information')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('resident_id')
                        ->label('Resident')
                        ->relationship('resident', 'last_name')
                        ->getOptionLabelFromRecordUsing(
                            fn ($record) => "{$record->first_name} {$record->last_name}"
                        )
                        ->searchable()
                        ->preload()
                        ->nullable()
                        ->helperText('Select if complainant is a registered resident.'),

                    Forms\Components\TextInput::make('name')
                        ->label('Complainant Name')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('address')
                        ->label('Complainant Address')
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Complaint Details')
                ->columns(2)
                ->schema([
                    // ── Use Complaint::TYPES from the model ──
                    Forms\Components\Select::make('complaint_type')
                        ->label('Complaint Type')
                        ->options(Complaint::TYPES)
                        ->required(),

                    // ── Use Complaint::STATUSES from the model ──
                    Forms\Components\Select::make('status')
                        ->options(Complaint::STATUSES)
                        ->required()
                        ->default('pending')
                        ->native(false),

                    Forms\Components\Textarea::make('description')
                        ->required()
                        ->rows(4)
                        ->columnSpanFull(),
                ]),

        ]);
    }

    // ─── Table ────────────────────────────────────────────────────────────────

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Complainant')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('resident.first_name')
                    ->label('Linked Resident')
                    ->formatStateUsing(fn ($state, $record) =>
                        $record->resident
                            ? "{$record->resident->first_name} {$record->resident->last_name}"
                            : '—'
                    )
                    ->default('—'),

                TextColumn::make('complaint_type')
                    ->label('Type')
                    ->badge()
                    ->color('warning')
                    ->formatStateUsing(fn ($state) => Complaint::TYPES[$state] ?? ucfirst($state)),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending'      => 'warning',
                        'under_review' => 'info',
                        'resolved'     => 'success',
                        'dismissed'    => 'gray',
                        default        => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => Complaint::STATUSES[$state] ?? ucfirst($state)),

                TextColumn::make('address')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('Filed On')
                    ->dateTime('M d, Y')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options(Complaint::STATUSES),

                SelectFilter::make('complaint_type')
                    ->label('Type')
                    ->options(Complaint::TYPES),
            ])
            ->actions([

                // ── Quick status buttons ───────────────────────────────────
                Tables\Actions\Action::make('mark_under_review')
                    ->label('Under Review')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->visible(fn (Complaint $record) => $record->status === 'pending')
                    ->action(function (Complaint $record) {
                        $record->update(['status' => 'under_review']);
                        self::notifyResident($record);
                        FilamentNotification::make()
                            ->title('Marked as Under Review')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('mark_resolved')
                    ->label('Resolve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Complaint $record) => in_array($record->status, ['pending', 'under_review']))
                    ->requiresConfirmation()
                    ->modalHeading('Resolve this complaint?')
                    ->modalDescription('This will notify the resident that their complaint has been resolved.')
                    ->action(function (Complaint $record) {
                        $record->update(['status' => 'resolved']);
                        self::notifyResident($record);
                        FilamentNotification::make()
                            ->title('Complaint Resolved')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('dismiss')
                    ->label('Dismiss')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Complaint $record) => in_array($record->status, ['pending', 'under_review']))
                    ->requiresConfirmation()
                    ->modalHeading('Dismiss this complaint?')
                    ->modalDescription('This will notify the resident that their complaint has been dismissed.')
                    ->action(function (Complaint $record) {
                        $record->update(['status' => 'dismissed']);
                        self::notifyResident($record);
                        FilamentNotification::make()
                            ->title('Complaint Dismissed')
                            ->warning()
                            ->send();
                    }),

                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()
                    ->after(function (Complaint $record) {
                        // Also notify resident when status is changed via the edit form
                        self::notifyResident($record);
                    }),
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
            'index'  => Pages\ListComplaints::route('/'),
            'create' => Pages\CreateComplaint::route('/create'),
            'edit'   => Pages\EditComplaint::route('/{record}/edit'),
        ];
    }

    // ─── Notify resident helper ───────────────────────────────────────────────

    public static function notifyResident(Complaint $complaint): void
    {
        $user = $complaint->resident?->user;

        if ($user) {
            $user->notify(new ComplaintStatusUpdated($complaint));
        }
    }
}