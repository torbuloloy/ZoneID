<?php

namespace App\Filament\Resources\DelegateResource\Pages;

use App\Filament\Resources\DelegateResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateDelegate extends CreateRecord
{
    protected static string $resource = DelegateResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // For individual registration
        if (!isset($data['delegates'])) {
            unset($data['is_group_registration']);
            return [
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'middle_name' => $data['middle_name'] ?? '',
                'age' => $data['age'],
                'circuit' => $data['circuit'],
                'church' => $data['church'],
                'concerns' => $data['concerns'],
            ];
        }

        // For group registration - create first delegate
        if (!empty($data['delegates'][0])) {
            $firstDelegate = [
                'first_name' => $data['delegates'][0]['first_name'],
                'last_name' => $data['delegates'][0]['last_name'],
                'middle_name' => $data['delegates'][0]['middle_name'] ?? '',
                'age' => $data['delegates'][0]['age'],
                'circuit' => $data['circuit'],
                'church' => $data['church'],
                'concerns' => $data['concerns'],

            ];

            if (count($data['delegates']) > 1) {
                for ($i = 1; $i < count($data['delegates']); $i++) {
                    static::getModel()::create([
                        'first_name' => $data['delegates'][$i]['first_name'],
                        'last_name' => $data['delegates'][$i]['last_name'],
                        'middle_name' => $data['delegates'][$i]['middle_name'] ?? '',
                        'age' => $data['delegates'][$i]['age'],
                        'circuit' => $data['circuit'],
                        'church' => $data['church'],
                        'concerns' => $data['concerns'],

                    ]);
                }
            }

            return $firstDelegate;
        }

        // Fallback
        return $data;
    }
}
