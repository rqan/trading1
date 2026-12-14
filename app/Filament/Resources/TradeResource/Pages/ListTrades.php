<?php

namespace App\Filament\Resources\TradeResource\Pages;

use App\Filament\Concerns\UsesDataTables;
use App\Filament\Resources\TradeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTrades extends ListRecords
{
    use UsesDataTables;

    protected static string $resource = TradeResource::class;

    protected static string $dataTableResource = 'trades';

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
