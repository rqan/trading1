<?php

namespace App\Filament\Resources\InviteCodeResource\Pages;

use App\Filament\Concerns\RedirectsToIndex;
use App\Filament\Resources\InviteCodeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateInviteCode extends CreateRecord
{
    use RedirectsToIndex;

    protected static string $resource = InviteCodeResource::class;
}
