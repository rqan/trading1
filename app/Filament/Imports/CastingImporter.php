<?php

namespace App\Filament\Imports;

use App\Models\Casting;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use League\Csv\Reader;
use Throwable;

class CastingImporter extends Importer
{
    protected static ?string $model = Casting::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('name')->requiredMapping()->rules(['required', 'max:255']),
            ImportColumn::make('series')->rules(['max:255']),
            ImportColumn::make('year')->requiredMapping()->rules(['required', 'integer']),
            ImportColumn::make('rarity_tier')
                ->castStateUsing(function (?string $state): string {
                    $normalized = strtolower(trim((string) $state));

                    return $normalized !== '' ? $normalized : 'mainline';
                })
                ->rules(['required', 'string', 'max:255']),
            ImportColumn::make('base_value')->requiredMapping()->rules(['required', 'numeric']),
        ];
    }

    public function resolveRecord(): ?Casting
    {
        return Casting::firstOrNew([
            'name' => $this->data['name'],
            'year' => $this->data['year'],
        ]);
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your casting import has completed and '.number_format($import->successful_rows).' '.str('row')->plural($import->successful_rows).' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' '.number_format($failedRowsCount).' '.str('row')->plural($failedRowsCount).' failed to import.';
        }

        return $body;
    }

    /**
     * Import castings directly from a raw CSV string without temporary file storage.
     *
     * @return array{imported: int, failed: int, errors: array<int, string>}
     */
    public static function importFromCsvString(string $csvContent): array
    {
        try {
            $reader = Reader::createFromString(trim($csvContent));
            $reader->setHeaderOffset(0);

            $headers = array_map(
                fn (string $header): string => strtolower(trim($header)),
                $reader->getHeader(),
            );
        } catch (Throwable $e) {
            return [
                'imported' => 0,
                'failed' => 1,
                'errors' => ['Format CSV tidak valid: '.$e->getMessage()],
            ];
        }

        foreach (['name', 'year', 'base_value'] as $requiredHeader) {
            if (! in_array($requiredHeader, $headers, true)) {
                return [
                    'imported' => 0,
                    'failed' => 1,
                    'errors' => ["Header CSV wajib memiliki kolom '{$requiredHeader}'."],
                ];
            }
        }

        $imported = 0;
        $failed = 0;
        $errors = [];

        try {
            foreach ($reader->getRecords($headers) as $offset => $row) {
                $rarityTier = strtolower(trim((string) ($row['rarity_tier'] ?? '')));

                $payload = [
                    'name' => trim((string) ($row['name'] ?? '')),
                    'series' => ($series = trim((string) ($row['series'] ?? ''))) !== '' ? $series : null,
                    'year' => trim((string) ($row['year'] ?? '')),
                    'rarity_tier' => $rarityTier !== '' ? $rarityTier : 'mainline',
                    'base_value' => trim((string) ($row['base_value'] ?? '')),
                ];

                $validator = Validator::make($payload, [
                    'name' => ['required', 'string', 'max:255'],
                    'series' => ['nullable', 'string', 'max:255'],
                    'year' => ['required', 'integer'],
                    'rarity_tier' => ['required', 'string', 'max:255'],
                    'base_value' => ['required', 'numeric'],
                ]);

                if ($validator->fails()) {
                    $failed++;
                    $lineNumber = $offset + 1;
                    $errors[] = "Baris {$lineNumber}: ".implode(' ', $validator->errors()->all());

                    continue;
                }

                $validated = $validator->validated();
                $slug = Str::slug($validated['name'].'-'.$validated['year']);

                try {
                    $casting = Casting::query()
                        ->where('slug', $slug)
                        ->orWhere(function ($query) use ($validated): void {
                            $query->where('name', $validated['name'])
                                ->where('year', (int) $validated['year']);
                        })
                        ->first() ?? new Casting;

                    $casting->name = $validated['name'];
                    $casting->year = (int) $validated['year'];
                    $casting->slug = $slug;
                    $casting->series = $validated['series'];
                    $casting->rarity_tier = $validated['rarity_tier'];
                    $casting->base_value = $validated['base_value'];
                    $casting->save();

                    $imported++;
                } catch (Throwable $e) {
                    $failed++;
                    $lineNumber = $offset + 1;
                    $errors[] = "Baris {$lineNumber}: ".$e->getMessage();
                }
            }
        } catch (Throwable $e) {
            $failed++;
            $errors[] = 'Gagal membaca baris CSV: '.$e->getMessage();
        }

        return [
            'imported' => $imported,
            'failed' => $failed,
            'errors' => $errors,
        ];
    }
}
