<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Concerns\UsesDataTables;
use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListUsers extends ListRecords
{
    use UsesDataTables;

    protected static string $resource = UserResource::class;

    protected static string $dataTableResource = 'users';

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
