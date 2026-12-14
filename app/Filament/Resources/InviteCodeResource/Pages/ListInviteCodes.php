<?php

namespace App\Filament\Resources\InviteCodeResource\Pages;

use App\Filament\Concerns\UsesDataTables;
use App\Filament\Resources\InviteCodeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInviteCodes extends ListRecords
{
    use UsesDataTables;

    protected static string $resource = InviteCodeResource::class;

    protected static string $dataTableResource = 'invite-codes';

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
