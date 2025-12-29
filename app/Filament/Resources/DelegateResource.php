<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DelegateResource\Pages;
use App\Filament\Resources\DelegateResource\RelationManagers;
use App\Models\Delegates;
use Filament\Forms\Components\Select;
use Filament\Forms\Get;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Collection;
use Filament\Forms;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Table;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DelegateResource extends Resource
{
    protected static ?string $model = Delegates::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Toggle::make('is_group_registration')
                    ->label('Group Registration')
                    ->live()
                    ->visible(fn ($record) => $record === null),

                // Individual registration fields
                Forms\Components\Section::make('Individual Registration')
                    ->schema([
                        Forms\Components\Grid::make(4)
                            ->schema([
                                Forms\Components\TextInput::make('first_name')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('last_name')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('middle_name')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('nickname')
                                    ->required()
                                    ->maxLength(255),
                                Select::make('suffix')
                                    ->options([
                                        'Jr.' => 'Jr.',
                                        'Sr.' => 'Sr.',
                                        'II' => 'II',
                                        'III' => 'III',
                                        'IV' => 'IV',
                                        'V' => 'V',
                                    ])
                                    ->placeholder('Suffix (optional)')
                                    ->default('""')
                                    ->nullable(),
                                Select::make('zone_id')
                                    ->label('Zone')
                                    ->relationship('zone', 'zone_name')
                                    ->required()
                                    ->reactive(),

                                Select::make('circuit_id')
                                    ->label('Circuit')
                                    ->required()
                                    ->options(fn (Get $get) =>
                                    \App\Models\Circuit::where('zone_id', $get('zone_id'))->pluck('circuit_name', 'id')
                                    )
                                    ->disabled(fn (Get $get) => !$get('zone_id'))
                                    ->placeholder('Select a circuit'),
                                Select::make('church_id')
                                    ->label('Church')
                                    ->required()
                                    ->options(fn (Get $get) =>
                                    \App\Models\Church::where('circuit_id', $get('circuit_id'))
                                        ->pluck('church_name', 'id')
                                        ->toArray())
                                    ->searchable()
                                    ->placeholder('Select a church')
                                    ->reactive(),
                                Forms\Components\TextInput::make('age')
                                    ->required()
                                    ->numeric()
                                    ->minValue(1)
                                    ->maxValue(99),
                                Select::make('role')
                                    ->label('Role')
                                    ->options([
                                        'delegate' => 'Delegate',
                                        'pastor' => 'Pastor',
                                        'driver' => 'Driver',
                                        'guardian' => 'Guardian',
                                        'working committee' => 'Working Committee',
                                    ])
                                    ->default('delegate')
                                    ->required(),
                                Forms\Components\Toggle::make('is_pk')
                                    ->label('Pastor’s Kid (PK)')
                                    ->default(false)
                                    ->dehydrateStateUsing(fn ($state) => $state ? 'yes' : 'no')
                                    ->afterStateHydrated(fn ($component, $state) =>
                                    $component->state($state === 'yes'))
                            ]),
                        Forms\Components\Textarea::make('concerns')
                            ->label('Health Concerns (if any)')
                            ->placeholder('NA if none')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ])
                    ->visible(fn (Forms\Get $get, $record) =>
                        $record !== null || !$get('is_group_registration')),

                // Group registration fields
                Forms\Components\Section::make('Group Registration')
                    ->schema([
                        Forms\Components\Repeater::make('delegates')
                            ->schema([
                                Forms\Components\TextInput::make('first_name')
                                    ->required()
                                    ->label('First Name')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('last_name')
                                    ->required()
                                    ->label('Last Name')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('middle_name')
                                    ->label('Middle Name')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('nickname')
                                    ->required()
                                    ->maxLength(255),
                                Select::make('suffix')
                                    ->label('Suffix')
                                    ->options([
                                        'Jr.' => 'Jr.',
                                        'Sr.' => 'Sr.',
                                        'II' => 'II',
                                        'III' => 'III',
                                        'IV' => 'IV',
                                        'V' => 'V',
                                    ])
                                    ->placeholder('Optional')
                                    ->default('""')
                                    ->nullable(),
                                Forms\Components\TextInput::make('age')
                                    ->required()
                                    ->numeric()
                                    ->minValue(1)
                                    ->maxValue(99),
                                Forms\Components\Textarea::make('concerns')
                                    ->label('Health Concerns (if any)')
                                    ->placeholder('NA if none')
                                    ->required()
                                    ->maxLength(255),
                                Select::make('role')
                                    ->label('Role')
                                    ->options([
                                        'delegate' => 'Delegate',
                                        'pastor' => 'Pastor',
                                        'driver' => 'Driver',
                                        'guardian' => 'Guardian',
                                        'working committee' => 'Working Committee',
                                    ])
                                    ->default('delegate')
                                    ->required(),
                                Forms\Components\Toggle::make('is_pk')
                                    ->label('Pastor’s Kid (PK)')
                                    ->default(false)
                                    ->dehydrateStateUsing(fn ($state) => $state ? 'yes' : 'no')
                                    ->afterStateHydrated(fn ($component, $state) =>
                                    $component->state($state === 'yes')),
                            ])
                            ->columns(4)
                            ->defaultItems(1)
                            ->createItemButtonLabel('Add Delegate')
                            ->label('Delegates List'),
                        Select::make('zone_id')
                            ->label('Zone')
                            ->relationship('zone', 'zone_name')
                            ->required()
                            ->reactive(),
                        Select::make('circuit_id')
                            ->label('Circuit')
                            ->required()
                            ->options(fn (Get $get) =>
                            \App\Models\Circuit::where('zone_id', $get('zone_id'))->pluck('circuit_name', 'id')
                            )
                            ->disabled(fn (Get $get) => !$get('zone_id'))
                            ->placeholder('Select a circuit'),
                        Select::make('church_id')
                            ->label('Church')
                            ->required()
                            ->options(fn (Get $get) =>
                            \App\Models\Church::where('circuit_id', $get('circuit_id'))
                                ->pluck('church_name', 'id')
                                ->toArray()
                            )
                            ->searchable()
                            ->placeholder('Select a church')
                            ->reactive(),
                    ])
                    ->columns(1)
                    ->visible(fn (Forms\Get $get, $record) =>
                        $record === null && $get('is_group_registration')),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('last_name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('first_name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nickname')
                    ->searchable()
                    ->sortable()
                    ->color(function (string $state): string {
                        $colors = ['primary', 'danger', 'warning', 'success', 'info', 'gray'];

                        return $colors[abs(crc32($state)) % count($colors)];
                    }),
                Tables\Columns\TextColumn::make('age')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('age_category')
                    ->label('Category')
                    ->badge()
                    ->getStateUsing(function ($record) {
                        $age = $record->age;

                        return match (true) {
                            $age < 12 => 'Children',
                            $age < 18 => 'Young Teens',
                            $age <= 30 => 'Young People',
                            default => 'Adults',
                        };
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'Children' => 'success',
                        'Young Teens' => 'info',
                        'Young People' => 'warning',
                        'Adults' => 'gray',
                    }),
                TextColumn::make('is_pk')
                    ->label('PK')
                    ->badge()
                    ->searchable()
                    ->sortable()
                    ->formatStateUsing(fn (string $state): string => strtoupper($state))
                    ->color(fn (string $state): string => match ($state) {
                        'yes' => 'success',
                        'no' => 'danger',
                        default => 'gray',
                    })
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('church.church_name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('role')
                    ->searchable()
                    ->sortable()
                    ->formatStateUsing(fn (string $state): string => ucwords($state)),

            ])
            ->poll('3s')
            ->defaultSort('id', 'desc')
            ->headerActions([
                \Filament\Tables\Actions\Action::make('export')
                    ->label('Export')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(function ($livewire) {
                        $filters = $livewire->filters ?? [];
                        return \Maatwebsite\Excel\Facades\Excel::download(
                            new \App\Exports\DelegatesExport($filters),
                            'delegates.xlsx'
                        );
                    }),
            ])
            ->filters([
                SelectFilter::make('zone_id')
                    ->label('Zone')
                    ->multiple()
                    ->relationship('zone', 'zone_name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('circuit_id')
                    ->label('Circuit')
                    ->relationship('circuit', 'circuit_name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('church_id')
                    ->label('Church')
                    ->relationship('church', 'church_name')
                    ->searchable()
                    ->preload(),
            ])

            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
//                Action::make('generateId')
//                    ->label('Generate ID')
//                    ->icon('heroicon-o-identification')
//                    ->action(function (Delegates $record) {
//                        // Generate PDF with ID card
//                        $pdf = Pdf::loadView('delegates.id-card', [
//                            'delegate' => $record
//                        ]);
//
//                        return response()->streamDownload(function () use ($pdf) {
//                            echo $pdf->output();
//                        }, $record->last_name . '_' . $record->first_name . '_ID.pdf');
//                    })
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('generateIds')
                        ->label('Generate IDs')
                        ->icon('heroicon-o-identification')
                        ->action(function (Collection $records) {
                            $pdf = Pdf::loadView('delegates.bulk-id-cards', [
                                'delegates' => $records
                            ]);

                            return response()->streamDownload(function () use ($pdf) {
                                echo $pdf->output();
                            }, 'delegate_ids.pdf');
                        })
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDelegates::route('/'),
            'create' => Pages\CreateDelegate::route('/create'),
            'edit' => Pages\EditDelegate::route('/{record}/edit'),
            'registration-summary' => Pages\RegistrationSummary::route('/summary'),
        ];
    }
}
