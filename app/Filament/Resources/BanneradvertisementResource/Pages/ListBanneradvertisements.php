<?php

namespace App\Filament\Resources\BanneradvertisementResource\Pages;

use App\Filament\Resources\BanneradvertisementResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBanneradvertisements extends ListRecords
{
    protected static string $resource = BanneradvertisementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
