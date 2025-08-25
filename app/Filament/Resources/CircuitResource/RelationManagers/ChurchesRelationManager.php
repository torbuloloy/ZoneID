<?php

namespace App\Filament\Resources\CircuitResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Validation\Rule;

class ChurchesRelationManager extends RelationManager
{
    protected static string $relationship = 'churches';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('church_name')
                    ->required()
                    ->rules(function ($record) {
                        return [
                            Rule::unique('churches', 'church_name')->ignore($record),
                        ];
                    })
                    ->validationMessages([
                        'unique' => 'This church already exists.',
                    ])
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('church_name')
            ->columns([
                Tables\Columns\TextColumn::make('church_name')
                ->searchable()
                ->label("Church "),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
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
}
