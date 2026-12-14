<?php

namespace App\Filament\Concerns;

use App\Filament\DataTables\AdminDataTableRegistry;

trait UsesDataTables
{
    public function getView(): string
    {
        return 'filament.pages.datatables-list-records';
    }

    public function getDataTableResourceKey(): string
    {
        return property_exists($this, 'dataTableResource')
            ? static::$dataTableResource
            : '';
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getDataTableColumns(): array
    {
        return AdminDataTableRegistry::frontendColumns($this->getDataTableResourceKey());
    }

    /**
     * @return array{0: int, 1: string}
     */
    public function getDataTableDefaultOrder(): array
    {
        $config = AdminDataTableRegistry::get($this->getDataTableResourceKey());

        return $config['defaultOrder'] ?? [1, 'asc'];
    }
}
