<?php

namespace App\Filament\Widgets;

use App\Models\Complaint;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentComplaintsWidget extends BaseWidget
{
    protected static ?int $sort = 3;
    protected int | string | array $columnSpan = 'full';
    protected static ?string $heading = 'Recent Complaints';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Complaint::query()
                    ->latest()
                    ->limit(5)
            )
            ->columns([
                TextColumn::make('name')
                    ->label('Complainant')
                    ->searchable(),

                TextColumn::make('complaint_type')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'noise'      => 'Noise Disturbance',
                        'garbage'    => 'Garbage Disposal',
                        'property'   => 'Property Dispute',
                        'harassment' => 'Harassment',
                        'illegal'    => 'Illegal Activity',
                        default      => ucfirst($state),
                    }),

                TextColumn::make('description')
                    ->limit(40)
                    ->tooltip(fn ($record) => $record->description),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'pending'       => 'warning',
                        'investigating' => 'info',
                        'resolved'      => 'success',
                        default         => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'pending'       => 'Pending',
                        'investigating' => 'Under Investigation',
                        'resolved'      => 'Resolved',
                        default         => ucfirst($state),
                    }),

                TextColumn::make('created_at')
                    ->label('Filed')
                    ->dateTime('M d, Y'),
            ]);
    }
}