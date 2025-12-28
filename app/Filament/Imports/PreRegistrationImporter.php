<?php

namespace App\Filament\Imports;

use App\Models\PreRegistration;
use App\Models\Church;
use App\Models\Circuit;
use App\Models\Zone;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Models\Import;

class PreRegistrationImporter extends Importer
{
    protected static ?string $model = PreRegistration::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('last_name'),
            ImportColumn::make('first_name'),
            ImportColumn::make('middle_name'),
            ImportColumn::make('age')->numeric(),
            ImportColumn::make('church_name'),
            ImportColumn::make('circuit_name'),
            ImportColumn::make('zone_name'),
            ImportColumn::make('role'),
            ImportColumn::make('concerns'),
        ];
    }

    public function resolveRecord(): ?PreRegistration
    {
        return new PreRegistration([
            'last_name'   => $this->data['last_name'],
            'first_name'  => $this->data['first_name'],
            'middle_name' => $this->data['middle_name'] ?? null,
            'age'         => $this->data['age'] ?? null,
            'role'        => $this->data['role'] ?? null,
            'concerns'    => $this->data['concerns'] ?? null,

            // 🔥 Name → ID resolution
            'church_id' => Church::where('name', $this->data['church_name'])->value('id'),
            'circuit_id' => Circuit::where('name', $this->data['circuit_name'])->value('id'),
            'zone_id' => Zone::where('name', $this->data['zone_name'])->value('id'),

            // Defaults
            'status' => 'pending',
            'submission_date' => now(),
        ]);
    }

    public function shouldSkipRow(): bool
    {
        return empty($this->data['last_name'])
            || empty($this->data['first_name']);
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        return "Delegates import completed.\n"
            . "Imported: {$import->successful_rows}\n"
            . "Failed: {$import->failed_rows}";
    }
}
