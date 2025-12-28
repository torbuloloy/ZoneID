<?php

namespace App\Filament\Resources;


use App\Filament\Imports\DelegateImporter;
use App\Filament\Imports\PreRegistrationImporter;
use Filament\Tables\Actions\ImportAction;
use App\Filament\Resources\PreRegistrationResource\Pages;
use App\Models\PreRegistration;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PreRegistrationResource extends Resource
{
    protected static ?string $model = PreRegistration::class;

    protected static ?string $navigationIcon = 'fluentui-globe-desktop-20-o';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('first_name')->label('First Name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('last_name')->label('Last Name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('age')->label('Age')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('church.church_name')->label('Church')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('zone.zone_name')->label('Zone')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('circuit.circuit_name')->label('Circuit')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('contact_number')->label('Contact Number')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('amount_paid')->label('Amount Paid')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('reference_number')->label('Reference Number')->searchable()->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->headerActions([
                ImportAction::make()
                    ->label('Import Delegates')
                    ->importer(PreRegistrationImporter::class),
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPreRegistrations::route('/'),
            'create' => Pages\CreatePreRegistration::route('/create'),
            'edit' => Pages\EditPreRegistration::route('/{record}/edit'),
        ];
    }
}
