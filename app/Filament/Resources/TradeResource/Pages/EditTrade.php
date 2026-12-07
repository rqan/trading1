<?php

namespace App\Filament\Resources\TradeResource\Pages;

use App\Filament\Concerns\RedirectsToIndex;
use App\Filament\Resources\TradeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTrade extends EditRecord
{
    use RedirectsToIndex;

    protected static string $resource = TradeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
