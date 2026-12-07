<?php

namespace App\Filament\Concerns;

trait RedirectsToIndex
{
    /**
     * Arahkan kembali ke halaman daftar (index) setelah berhasil membuat atau mengedit record.
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
