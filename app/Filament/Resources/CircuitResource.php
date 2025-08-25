<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CircuitResource\Pages;
use App\Filament\Resources\CircuitResource\RelationManagers;
use App\Filament\Resources\CircuitResource\RelationManagers\ChurchesRelationManager;
use App\Models\Circuit;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CircuitResource extends Resource
{
    protected static ?string $model = Circuit::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('circuit_name')
                    ->label('Circuit Name')
                    ->required()
                    ->unique()
                    ->maxLength(255),
                Select::make('zone_id')
                    ->label('Zone')
                    ->relationship('zone', 'zone_name')
                    ->searchable()
                    ->preload()
                    ->required(),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('circuit_name')->label('Circuit Name')->searchable()->sortable(),
                TextColumn::make('zone.zone_name')->label('Zone')->searchable()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('zone_id')
                    ->label('Zone')
                    ->relationship('zone', 'zone_name')
                    ->searchable()
                    ->preload()
                    ->multiple(),
                Tables\Filters\SelectFilter::make('circuit_id')
                    ->label('Circuit')
                    ->options(Circuit::pluck('circuit_name', 'id')->toArray())
                    ->searchable()
                    ->multiple(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            ChurchesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCircuits::route('/'),
            'create' => Pages\CreateCircuit::route('/create'),
            'edit' => Pages\EditCircuit::route('/{record}/edit'),
        ];
    }
}
