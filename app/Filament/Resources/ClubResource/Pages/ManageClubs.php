<?php

namespace App\Filament\Resources\ClubResource\Pages;

use App\Filament\Concerns\UsesDataTables;
use App\Filament\Resources\ClubResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageClubs extends ManageRecords
{
    use UsesDataTables;

    protected static string $resource = ClubResource::class;

    protected static string $dataTableResource = 'clubs';

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
