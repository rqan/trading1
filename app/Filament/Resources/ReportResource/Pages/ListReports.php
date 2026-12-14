<?php

namespace App\Filament\Resources\ReportResource\Pages;

use App\Filament\Concerns\UsesDataTables;
use App\Filament\Resources\ReportResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListReports extends ListRecords
{
    use UsesDataTables;

    protected static string $resource = ReportResource::class;

    protected static string $dataTableResource = 'reports';

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
