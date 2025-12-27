<?php

namespace App\Filament\Resources\DelegateResource\Pages;

use App\Filament\Resources\DelegateResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Delegates;
use App\Models\Circuit;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\Model;
use Filament\Notifications\Notification;
use Illuminate\Database\QueryException;

class CreateDelegate extends CreateRecord
{
    protected static string $resource = DelegateResource::class;

    protected static bool $canCreateAnother = false;
    protected array $createdIds = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Log form data for debugging
        \Log::info('Form data submitted', $data);

        // Handle individual registration
        if (!isset($data['is_group_registration']) || !$data['is_group_registration']) {
            $validator = Validator::make($data, [
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'nickname' => 'required|string|max:255',
                'age' => 'required|integer|min:1|max:99',
                'concerns' => 'required|string|max:255',
                'zone_id' => 'required|exists:zones,id',
                'circuit_id' => 'required|exists:circuits,id',
                'church_id' => 'required|exists:churches,id',
                'role' => 'required|in:delegate,pastor,driver,guardian,working committee',
            ]);

            if ($validator->fails()) {
                \Log::error('Validation failed for individual registration', $validator->errors()->toArray());
                throw new ValidationException($validator);
            }

            return [
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'middle_name' => $data['middle_name'] ?? null,
                'nickname' => $data['nickname'] ?? null,
                'suffix' => $data['suffix'] ?? '',
                'age' => $data['age'],
                'circuit_id' => $data['circuit_id'] ?? null,
                'zone_id' => $data['zone_id'] ?? null,
                'church_id' => $data['church_id'],
                'concerns' => $data['concerns'],
                'role' => $data['role'],
            ];
        }

        // Handle group registration
        $validator = Validator::make($data, [
            'delegates' => 'required|array|min:1',
            'delegates.*.first_name' => 'required|string|max:255',
            'delegates.*.last_name' => 'required|string|max:255',
            'delegates.*.nickname' => 'required|string|max:255',
            'delegates.*.age' => 'required|integer|min:1|max:99',
            'delegates.*.concerns' => 'required|string|max:255',
            'delegates.*.role' => 'required|in:delegate,pastor',
            'zone_id' => 'required|exists:zones,id',
            'circuit_id' => 'required|exists:circuits,id',
            'church_id' => 'required|exists:churches,id',
        ]);

        if ($validator->fails()) {
            \Log::error('Validation failed for group registration', $validator->errors()->toArray());
            throw new ValidationException($validator);
        }

        return $data;
    }

    public function create(bool $another = false): void
    {
        $data = $this->form->getState();

        // ✅ INDIVIDUAL → let Filament handle it
        if (empty($data['is_group_registration'])) {
            parent::create($another);
            return;
        }

        // ✅ GROUP REGISTRATION → FULL MANUAL CONTROL
        $this->createdIds = [];

        foreach ($data['delegates'] as $index => $delegate) {
            try {
                $created = Delegates::create([
                    'first_name' => $delegate['first_name'],
                    'last_name' => $delegate['last_name'],
                    'middle_name' => $delegate['middle_name'] ?? null,
                    'suffix' => $delegate['suffix'] ?? '',
                    'nickname' => $delegate['nickname'],
                    'age' => $delegate['age'],
                    'circuit_id' => $data['circuit_id'],
                    'zone_id' => $data['zone_id'],
                    'church_id' => $data['church_id'],
                    'concerns' => $delegate['concerns'],
                    'role' => $delegate['role'],
                ]);

                $this->createdIds[] = $created->id;

            } catch (QueryException $e) {
                if ($e->errorInfo[1] == 1062) {
                    $fullName = trim(
                        $delegate['first_name'].' '.
                        ($delegate['middle_name'] ?? '').' '.
                        $delegate['last_name'].' '.
                        ($delegate['suffix'] ?? '')
                    );

                    Notification::make()
                        ->danger()
                        ->title('Duplicate Entry')
                        ->body("Duplicate delegate: {$fullName}")
                        ->persistent()
                        ->send();

                    return; // 🔑 EXIT CLEANLY
                }

                throw $e;
            }
        }

        // ✅ SUCCESS FLOW
        Session::put('created_delegate_ids', $this->createdIds);

        Notification::make()
            ->success()
            ->title('Delegates registered')
            ->body(count($this->createdIds).' delegates successfully registered.')
            ->send();

        $this->redirect(DelegateResource::getUrl('registration-summary'));
    }


    protected function getRedirectUrl(): string
    {
        Session::put('created_delegate_ids', $this->createdIds);
        return DelegateResource::getUrl('registration-summary');
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Delegate added')
            ->body('The delegate has been successfully registered.');
    }
}
