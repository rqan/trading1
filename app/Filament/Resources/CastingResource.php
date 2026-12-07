<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CastingResource\Pages;
use App\Filament\Resources\CastingResource\RelationManagers;
use App\Models\Casting;
use App\Services\StatsService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CastingResource extends Resource
{
    protected static ?string $model = Casting::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required(),
                Forms\Components\TagsInput::make('alias')
                    ->helperText('Nama alternatif pencarian'),
                Forms\Components\Select::make('series')
                    ->searchable()
                    ->options(fn (): array => Casting::seriesOptions())
                    ->getOptionLabelUsing(fn (?string $value): ?string => $value)
                    ->createOptionForm([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Series')
                            ->required()
                            ->maxLength(255),
                    ])
                    ->createOptionUsing(fn (array $data): string => trim($data['name'])),
                Forms\Components\TextInput::make('year')
                    ->required()
                    ->numeric(),
                Forms\Components\Select::make('rarity_tier')
                    ->searchable()
                    ->options(fn (): array => Casting::rarityTierOptions())
                    ->getOptionLabelUsing(fn (?string $value): ?string => Casting::rarityTierLabel($value))
                    ->createOptionForm([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Rarity Tier')
                            ->required()
                            ->maxLength(255),
                    ])
                    ->createOptionUsing(fn (array $data): string => strtolower(trim($data['name'])))
                    ->required()
                    ->default('mainline'),
                Forms\Components\TextInput::make('base_value')
                    ->required()
                    ->numeric()
                    ->default(0),
                Forms\Components\Select::make('demand')
                    ->options(Casting::demandOptions())
                    ->formatStateUsing(fn (?int $state): int => Casting::normalizeDemandToOption($state))
                    ->required()
                    ->default(50),
                Forms\Components\FileUpload::make('image_url')
                    ->label('Gambar Casting')
                    ->image()
                    ->disk(Casting::imageDisk())
                    ->directory('castings')
                    ->visibility('public')
                    ->maxSize(2048)
                    ->imageEditor()
                    ->nullable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image_url')
                    ->label('Gambar')
                    ->disk(Casting::imageDisk())
                    ->circular(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('series')
                    ->searchable(),
                Tables\Columns\TextColumn::make('year')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('rarity_tier')
                    ->formatStateUsing(fn (?string $state): ?string => Casting::rarityTierLabel($state))
                    ->searchable(),
                Tables\Columns\TextColumn::make('base_value')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('demand')
                    ->badge()
                    ->formatStateUsing(fn (?int $state): string => Casting::demandToGrade($state))
                    ->color(fn (?int $state): string => match (Casting::demandToGrade($state)) {
                        'SS' => 'danger',
                        'S' => 'warning',
                        'A' => 'success',
                        'B' => 'info',
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('cached_trend_7d')
                    ->label('Tren 7H')
                    ->suffix('%')
                    ->sortable()
                    ->color(fn ($state) => $state > 0 ? 'success' : ($state < 0 ? 'danger' : 'gray')),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('snapshot')
                    ->label('Catat Snapshot')
                    ->icon('heroicon-o-camera')
                    ->action(function (Casting $record, StatsService $service) {
                        $record->snapshots()->updateOrCreate(
                            ['recorded_on' => now()->format('Y-m-d')],
                            ['value' => $record->base_value, 'demand' => $record->demand]
                        );
                        $service->updateCastingStats($record);
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\SnapshotsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCastings::route('/'),
            'create' => Pages\CreateCasting::route('/create'),
            'edit' => Pages\EditCasting::route('/{record}/edit'),
        ];
    }
}
