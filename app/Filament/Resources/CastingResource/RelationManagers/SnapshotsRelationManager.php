<?php

namespace App\Filament\Resources\CastingResource\RelationManagers;

use App\Models\Casting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class SnapshotsRelationManager extends RelationManager
{
    protected static string $relationship = 'snapshots';

    protected static ?string $title = 'Riwayat Snapshot Historis';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\DatePicker::make('recorded_on')->required()->unique(ignoreRecord: true),
                Forms\Components\TextInput::make('value')->numeric()->required(),
                Forms\Components\Select::make('demand')
                    ->options(Casting::demandOptions())
                    ->formatStateUsing(fn (?int $state): int => Casting::normalizeDemandToOption($state))
                    ->required()
                    ->default(50),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('recorded_on')
            ->columns([
                Tables\Columns\TextColumn::make('recorded_on')->date()->sortable(),
                Tables\Columns\TextColumn::make('value')->numeric()->sortable(),
                Tables\Columns\TextColumn::make('demand')
                    ->badge()
                    ->formatStateUsing(fn (?int $state): string => Casting::demandToGrade($state)),
            ])
            ->defaultSort('recorded_on', 'desc')
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
            ->bulkActions([Tables\Actions\DeleteBulkAction::make()]);
    }
}
