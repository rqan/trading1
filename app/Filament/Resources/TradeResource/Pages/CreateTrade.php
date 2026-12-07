<?php

namespace App\Filament\Resources\TradeResource\Pages;

use App\Filament\Concerns\RedirectsToIndex;
use App\Filament\Resources\TradeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTrade extends CreateRecord
{
    use RedirectsToIndex;

    protected static string $resource = TradeResource::class;
}
