<?php

namespace App\Filament\Resources\ReportResource\Pages;

use App\Filament\Concerns\RedirectsToIndex;
use App\Filament\Resources\ReportResource;
use Filament\Resources\Pages\CreateRecord;

class CreateReport extends CreateRecord
{
    use RedirectsToIndex;

    protected static string $resource = ReportResource::class;
}
