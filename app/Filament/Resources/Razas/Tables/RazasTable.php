<?php

namespace App\Filament\Resources\Razas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RazasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('especie.nombreEspecie')
                    ->label('Especie')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nombreRaza')
                    ->label('Raza')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->successNotificationTitle('Raza eliminada correctamente.'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->authorizeIndividualRecords()
                        ->successNotificationTitle('Razas elegibles eliminadas correctamente.'),
                ]),
            ]);
    }
}