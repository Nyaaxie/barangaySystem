<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CertificateResource\Pages;
use App\Models\Certificate;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section;
use Filament\Tables\Actions\Action;         // ← add this
use Barryvdh\DomPDF\Facade\Pdf;            // ← add this

class CertificateResource extends Resource
{
    protected static ?string $model = Certificate::class;
    protected static ?string $navigationGroup = 'Resident Services';
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Certificates';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Resident')
                    ->schema([
                        Select::make('resident_id')
                            ->label('Select Resident')
                            ->relationship('resident', 'last_name')
                            ->getOptionLabelFromRecordUsing(
                                fn ($record) => "{$record->first_name} {$record->last_name}"
                            )
                            ->searchable()
                            ->preload()
                            ->required(),
                    ]),

                Section::make('Certificate Details')
                    ->description('Fill in the information for the barangay certificate.')
                    ->schema([
                        Select::make('certificate_type')
                            ->label('Certificate Type')
                            ->options([
                                'barangay_clearance'         => 'Barangay Clearance',
                                'certification_of_indigency' => 'Certificate of Indigency',
                                'certification_of_residency' => 'Certificate of Residency',
                            ])
                            ->required()
                            ->native(false),

                        Select::make('status')
                            ->options([
                                'pending'  => 'Pending',
                                'approved' => 'Approved',
                                'released' => 'Released',
                                'rejected' => 'Rejected',
                            ])
                            ->default('pending')
                            ->required()
                            ->native(false),

                        TextInput::make('purpose')
                            ->label('Purpose')
                            ->placeholder('e.g., Job Application, Scholarship')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('issued_by')
                            ->label('Issued By')
                            ->default('Punong Barangay')
                            ->required()
                            ->maxLength(255),

                        DatePicker::make('date_issued')
                            ->label('Date Issued')
                            ->default(now())
                            ->required(),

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
                    ->searchable()
                    ->sortable(),

                TextColumn::make('certificate_type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'barangay_clearance'         => 'Barangay Clearance',
                        'certification_of_indigency' => 'Certificate of Indigency',
                        'certification_of_residency' => 'Certificate of Residency',
                        default                      => ucfirst($state),
                    })
                    ->color('info'),

                TextColumn::make('purpose')
                    ->limit(30)
                    ->tooltip(fn ($record) => $record->purpose),

                TextColumn::make('issued_by')
                    ->label('Issued By')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending'  => 'warning',
                        'approved' => 'info',
                        'released' => 'success',
                        'rejected' => 'danger',
                        default    => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => ucfirst($state)),

                TextColumn::make('date_issued')
                    ->label('Date Issued')
                    ->date('M d, Y')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Requested On')
                    ->dateTime('M d, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending'  => 'Pending',
                        'approved' => 'Approved',
                        'released' => 'Released',
                        'rejected' => 'Rejected',
                    ]),

                SelectFilter::make('certificate_type')
                    ->label('Type')
                    ->options([
                        'barangay_clearance'         => 'Barangay Clearance',
                        'certification_of_indigency' => 'Certificate of Indigency',
                        'certification_of_residency' => 'Certificate of Residency',
                    ]),
            ])
            ->actions([
    Tables\Actions\ViewAction::make(),
    Tables\Actions\EditAction::make(),

    Action::make('download_pdf')
        ->label('Download PDF')
        ->icon('heroicon-o-document-arrow-down')
        ->color('success')
        ->visible(fn ($record) => in_array($record->status, ['approved', 'released']))
        ->form([
            Select::make('paper_size')
                ->label('Paper Size')
                ->options([
                    'a4'     => 'A4 (210 × 297mm)',
                    'legal'  => 'Legal (8.5" × 14")',
                    'letter' => 'Letter (8.5" × 11")',
                ])
                ->default('a4')
                ->required()
                ->native(false),

            Select::make('orientation')
                ->label('Orientation')
                ->options([
                    'portrait'  => 'Portrait',
                    'landscape' => 'Landscape',
                ])
                ->default('portrait')
                ->required()
                ->native(false),
        ])
        ->modalHeading('Download Certificate PDF')
        ->modalSubmitActionLabel('Download')
        ->action(function ($record, array $data) {
            $view = match($record->certificate_type) {
                'barangay_clearance'         => 'pdf.barangay-clearance',
                'certification_of_indigency' => 'pdf.certificate-of-indigency',
                'certification_of_residency' => 'pdf.certificate-of-residency',
                default                      => 'pdf.barangay-clearance',
            };

            $pdf = Pdf::loadView($view, ['certificate' => $record])
                ->setPaper($data['paper_size'], $data['orientation']);

            return response()->streamDownload(
                fn () => print($pdf->output()),
                "certificate-{$record->id}-{$record->resident->last_name}.pdf"
            );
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
            'index'  => Pages\ListCertificates::route('/'),
            'create' => Pages\CreateCertificate::route('/create'),
            'edit'   => Pages\EditCertificate::route('/{record}/edit'),
        ];
    }
}