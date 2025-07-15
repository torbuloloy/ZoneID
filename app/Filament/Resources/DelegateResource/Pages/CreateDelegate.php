<?php

namespace App\Filament\Resources\DelegateResource\Pages;

use App\Filament\Resources\DelegateResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Delegates;
use App\Models\Circuit;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\Model;

class CreateDelegate extends CreateRecord
{
    protected static string $resource = DelegateResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Handle individual registration
        if (!isset($data['is_group_registration']) || !$data['is_group_registration']) {
            $validator = Validator::make($data, [
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'church' => 'required|string|max:255',
                'age' => 'required|integer|min:1|max:99',
                'concerns' => 'required|string|max:255',
                'zone_id' => 'required|exists:zones,id',
                'circuit_id' => 'required|exists:circuits,id',
            ]);

            if ($validator->fails()) {
                throw new ValidationException($validator);
            }

            $circuit = Circuit::find($data['circuit_id']);
            return [
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'middle_name' => $data['middle_name'] ?? null,
                'age' => $data['age'],
                'circuit' => $circuit ? $circuit->circuit_name : '',
                'circuit_id' => $data['circuit_id'] ?? null,
                'zone_id' => $data['zone_id'] ?? null,
                'church' => $data['church'],
                'concerns' => $data['concerns'],
            ];
        }

        // Handle group registration
        $validator = Validator::make($data, [
            'delegates' => 'required|array|min:1',
            'delegates.*.first_name' => 'required|string|max:255',
            'delegates.*.last_name' => 'required|string|max:255',
            'delegates.*.age' => 'required|integer|min:1|max:99',
            'church' => 'required|string|max:255',
            'concerns' => 'required|string|max:255',
            'zone_id' => 'required|exists:zones,id',
            'circuit_id' => 'required|exists:circuits,id',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return $data;
    }

    protected function handleRecordCreation(array $data): Model
    {
        if (!isset($data['is_group_registration']) || !$data['is_group_registration']) {
            return parent::handleRecordCreation($data);
        }

        // Handle group registration
        $circuit = Circuit::find($data['circuit_id']);
        $records = [];

        foreach ($data['delegates'] as $delegate) {
            $records[] = Delegates::create([
                'first_name' => $delegate['first_name'],
                'last_name' => $delegate['last_name'],
                'middle_name' => $delegate['middle_name'] ?? null,
                'age' => $delegate['age'],
                'circuit' => $circuit ? $circuit->circuit_name : '',
                'circuit_id' => $data['circuit_id'] ?? null,
                'zone_id' => $data['zone_id'] ?? null,
                'church' => $data['church'],
                'concerns' => $data['concerns'],
            ]);
        }

        // Return the first record for Filament's post-creation handling
        return $records[0];
    }
}
