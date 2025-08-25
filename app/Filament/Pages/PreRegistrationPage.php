<?php

namespace App\Filament\Pages;

use App\Models\Church;
use App\Models\Circuit;
use App\Models\PreRegistration;
use App\Models\Zone;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class PreRegistrationPage extends Page
{
    protected static ?string $navigationIcon = null;
    protected static bool $shouldRegisterNavigation = false;
    protected static string $view = 'filament.pages.pre-registration-page';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('first_name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('last_name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('middle_name')
                    ->maxLength(255),
                Select::make('zone_id')
                    ->label('Zone')
                    ->options(Zone::pluck('zone_name', 'id'))
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(fn (callable $set) => $set('circuit_id', null)),
                Select::make('circuit_id')
                    ->label('Circuit')
                    ->options(function (callable $get) {
                        $zoneId = $get('zone_id');
                        if ($zoneId) {
                            return Circuit::where('zone_id', $zoneId)->pluck('circuit_name', 'id');
                        }
                        return [];
                    })
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(fn (callable $set) => $set('church_id', null)),
                Select::make('church_id')
                    ->label('Church')
                    ->options(function (callable $get) {
                        $circuitId = $get('circuit_id');
                        if ($circuitId) {
                            return Church::where('circuit_id', $circuitId)->pluck('church_name', 'id');
                        }
                        return [];
                    })
                    ->required(),
                TextInput::make('age')
                    ->numeric()
                    ->minValue(1),
                TextInput::make('role')
                    ->maxLength(255),
                Forms\Components\Textarea::make('concerns')
                    ->maxLength(65535),
                FileUpload::make('proof_of_payment')
                    ->label('GCash Payment Screenshot')
                    ->image()
                    ->required()
                    ->acceptedFileTypes(['image/jpeg', 'image/png'])
                    ->directory('proof-of-payment')
                    ->disk('public')
                    ->visibility('public')
                    ->maxSize(2048),
            ])
            ->statePath('data')
            ->model(PreRegistration::class);
    }

    public function submit(): void
    {
        $data = $this->form->getState();

        try {
            PreRegistration::create($data + [
                    'status' => 'pending',
                    'submission_date' => now(),
                ]);

            Notification::make()
                ->title('Success')
                ->body('Your pre-registration has been submitted successfully!')
                ->success()
                ->send();

            $this->form->fill(); // Reset form
        } catch (\Exception $e) {
            Notification::make()
                ->title('Error')
                ->body('There was an error submitting your pre-registration. Please try again.')
                ->danger()
                ->send();
        }
    }

    protected function getFormActions(): array
    {
        return [
            Forms\Components\Actions\Action::make('submit')
                ->label('Submit Pre-Registration')
                ->submit('submit'),
        ];
    }

    // Correct method to define middleware
    public static function middleware(): array
    {
        return [];
    }
}
