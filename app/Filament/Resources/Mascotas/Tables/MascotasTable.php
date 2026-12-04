<?php

namespace App\Filament\Resources\Mascotas\Tables;

use App\Filament\Resources\Solicituds\SolicitudResource;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MascotasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nombre')
                    ->label('Nombre')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('raza.especie.nombreEspecie')
                    ->label('Especie')
                    ->sortable(),

                TextColumn::make('raza.nombreRaza')
                    ->label('Raza')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('estadoMascota.nombreEstado')
                    ->label('Estado')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Disponible' => 'success',
                        'En proceso de adopción' => 'warning',
                        'Adoptado' => 'info',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('edadEstimadaMeses')
                    ->label('Edad (meses)')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('sexo')
                    ->label('Sexo')
                    ->formatStateUsing(fn (string $state): string => $state === 'M' ? 'Macho' : 'Hembra'),

                TextColumn::make('tamanio')
                    ->label('Tamaño'),

                TextColumn::make('fechaIngreso')
                    ->label('Fecha de Ingreso')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('usuario.nombre')
                    ->label('Registrado por')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('idEstadoMascota')
                    ->label('Estado')
                    ->relationship('estadoMascota', 'nombreEstado'),
            ])
            ->recordActions([
                Action::make('solicitarAdopcion')
                    ->label('Solicitar adopción')
                    ->icon(Heroicon::OutlinedDocumentPlus)
                    ->color('success')
                    ->visible(fn ($record): bool => in_array($record->estadoMascota?->nombreEstado, ['Disponible', 'En proceso de adopción']))
                    ->url(fn ($record): string => SolicitudResource::getUrl('create', [
                        'idMascota' => $record->idMascota,
                    ])),
                EditAction::make(),
                DeleteAction::make()
                    ->successNotificationTitle('Mascota eliminada del registro.'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->authorizeIndividualRecords()
                        ->successNotificationTitle('Mascotas elegibles eliminadas correctamente.'),
                ]),
            ]);
    }
}