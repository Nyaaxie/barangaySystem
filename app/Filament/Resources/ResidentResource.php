<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ResidentResource\Pages;
use App\Models\Resident;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;

class ResidentResource extends Resource
{

protected static ?string $navigationGroup = 'Resident Services';
protected static ?string $navigationIcon  = 'heroicon-o-users';
protected static ?int    $navigationSort  = 1;
    protected static ?string $model = Resident::class;
    

    protected static ?string $navigationLabel = 'Residents';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Section::make('Linked User Account')
                    ->description('Link this resident to a registered user account so they can log in.')
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->label('User Account')
                            ->options(
                                User::where('role', 'resident')
                                    ->doesntHave('resident')
                                    ->orWhereHas('resident', fn($q) => 
                                        $q->where('id', request()->route('record'))
                                    )
                                    ->pluck('email', 'id')
                            )
                            ->searchable()
                            ->nullable()
                            ->placeholder('Select a user account (optional)')
                            ->helperText('Only resident accounts without a linked profile are shown.'),
                    ]),

                Forms\Components\Section::make('Personal Information')
                    ->schema([
                        Forms\Components\TextInput::make('first_name')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('last_name')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\Select::make('gender')
                            ->required()
                            ->options([
                                'male'   => 'Male',
                                'female' => 'Female',
                                'other'  => 'Other',
                            ]),

                        Forms\Components\DatePicker::make('birthdate')
                            ->required()
                            ->maxDate(now()),

                        Forms\Components\Select::make('civil_status')
                            ->required()
                            ->options([
                                'single'    => 'Single',
                                'married'   => 'Married',
                                'widowed'   => 'Widowed',
                                'separated' => 'Separated',
                                'annulled'  => 'Annulled',
                            ]),

                        Forms\Components\Select::make('voter_status')
                            ->required()
                            ->options([
                                'registered'     => 'Registered',
                                'not_registered' => 'Not Registered',
                            ]),

                        Forms\Components\TextInput::make('contact_number')
                            ->required()
                            ->maxLength(11)
                            ->tel(),

                        Forms\Components\TextInput::make('occupation')
                            ->nullable()
                            ->maxLength(255),

                        Forms\Components\Textarea::make('address')
                            ->required()
                            ->columnSpanFull(),
                    ])->columns(2),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('last_name')
                    ->label('Last Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('first_name')
                    ->label('First Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('gender')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'male'   => 'info',
                        'female' => 'success',
                        default  => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => ucfirst($state)),

                TextColumn::make('voter_status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'registered'     => 'success',
                        'not_registered' => 'warning',
                        default          => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'registered'     => 'Registered',
                        'not_registered' => 'Not Registered',
                        default          => ucfirst($state),
                    }),

                TextColumn::make('contact_number')
                    ->label('Contact No.'),

                TextColumn::make('user.email')
                    ->label('Linked Account')
                    ->badge()
                    ->color(fn ($state) => $state ? 'success' : 'warning')
                    ->default('No account'),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('gender')
                    ->options([
                        'male'   => 'Male',
                        'female' => 'Female',
                        'other'  => 'Other',
                    ]),

                SelectFilter::make('voter_status')
                    ->options([
                        'registered'     => 'Registered',
                        'not_registered' => 'Not Registered',
                    ]),
            ])
            ->actions([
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
            'index'  => Pages\ListResidents::route('/'),
            'create' => Pages\CreateResident::route('/create'),
            'edit'   => Pages\EditResident::route('/{record}/edit'),
        ];
    }
}