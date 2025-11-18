<?php

namespace App\Filament\Resources\DelegateResource\Pages;

use App\Filament\Resources\DelegateResource;
use App\Models\Delegates;
use Filament\Actions\Action;
use Filament\Resources\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Session;

class RegistrationSummary extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string $resource = DelegateResource::class;

    protected static string $view = 'filament.resources.delegate-resource.pages.registration-summary';

    // Change the title to be user-friendly
    protected ?string $heading = 'Registration Summary';

    // 1. Define the "Done" button in the top right
    protected function getHeaderActions(): array
    {
        return [
            Action::make('done')
                ->label('Done')
                ->color('success')
                ->url(DelegateResource::getUrl('index')) // Redirect to list when done
                ->icon('heroicon-m-check'),
        ];
    }

    // 2. Define the table to show the added users
    public function table(Table $table): Table
    {
        return $table
            ->query(function () {
                // Get IDs stored in session from the Create page
                $ids = Session::get('created_delegate_ids', []);

                // If no IDs (e.g., direct access), show nothing or handle gracefully
                if (empty($ids)) {
                    return Delegates::query()->whereRaw('1 = 0');
                }

                return Delegates::query()->whereIn('id', $ids);
            })
            ->columns([
                TextColumn::make('first_name')->label('First Name'),
                TextColumn::make('last_name')->label('Last Name'),
                TextColumn::make('nickname')->label('Nickname'),
                TextColumn::make('church.church_name')->label('Church'),
                TextColumn::make('role')->label('Role'),
            ])
            ->paginated(false); // Show all added records in one list
    }
}
