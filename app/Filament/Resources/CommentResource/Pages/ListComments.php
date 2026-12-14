<?php

namespace App\Filament\Resources\CommentResource\Pages;

use App\Filament\Concerns\UsesDataTables;
use App\Filament\Resources\CommentResource;
use Filament\Resources\Pages\ListRecords;

class ListComments extends ListRecords
{
    use UsesDataTables;

    protected static string $resource = CommentResource::class;

    protected static string $dataTableResource = 'comments';
}
