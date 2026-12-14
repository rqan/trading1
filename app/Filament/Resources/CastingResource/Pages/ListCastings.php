<?php

namespace App\Filament\Resources\CastingResource\Pages;

use App\Filament\Concerns\UsesDataTables;
use App\Filament\Imports\CastingImporter;
use App\Filament\Resources\CastingResource;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListCastings extends ListRecords
{
    use UsesDataTables;

    protected static string $resource = CastingResource::class;

    protected static string $dataTableResource = 'castings';

    protected function getHeaderActions(): array
    {
        return [
            Actions\ImportAction::make()
                ->importer(CastingImporter::class),
            Actions\Action::make('importCsvText')
                ->label('Paste CSV')
                ->icon('heroicon-o-clipboard-document-list')
                ->color('gray')
                ->form([
                    Forms\Components\Textarea::make('csv_content')
                        ->label('CSV Content')
                        ->placeholder("name,series,year,rarity_tier,base_value\nNissan 350Z Custom,Tokyo Drift,2026,silver_series,85000")
                        ->rows(12)
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $result = CastingImporter::importFromCsvString($data['csv_content']);

                    $body = "{$result['imported']} casting berhasil diimpor.";
                    if ($result['failed'] > 0) {
                        $body .= " {$result['failed']} baris gagal.";
                        if ($result['errors'] !== []) {
                            $body .= ' '.implode(' | ', array_slice($result['errors'], 0, 3));
                        }
                    }

                    $notification = Notification::make()
                        ->title('Import CSV selesai')
                        ->body($body);

                    if ($result['failed'] > 0 && $result['imported'] === 0) {
                        $notification->danger();
                    } elseif ($result['failed'] > 0) {
                        $notification->warning();
                    } else {
                        $notification->success();
                    }

                    $notification->send();
                }),
            Actions\CreateAction::make(),
        ];
    }
}
