<?php

namespace App\Filament\Resources\BanneradvertisementResource\Pages;

use App\Filament\Resources\BanneradvertisementResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBanneradvertisement extends EditRecord
{
    protected static string $resource = BanneradvertisementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
