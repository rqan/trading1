<?php

namespace App\Filament\Resources\CastingResource\Pages;

use App\Filament\Concerns\RedirectsToIndex;
use App\Filament\Resources\CastingResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCasting extends CreateRecord
{
    use RedirectsToIndex;

    protected static string $resource = CastingResource::class;
}
