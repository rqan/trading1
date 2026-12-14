<?php

namespace App\Filament\Resources\PostResource\Pages;

use App\Filament\Concerns\UsesDataTables;
use App\Filament\Resources\PostResource;
use Filament\Resources\Pages\ListRecords;

class ListPosts extends ListRecords
{
    use UsesDataTables;

    protected static string $resource = PostResource::class;

    protected static string $dataTableResource = 'posts';
}
