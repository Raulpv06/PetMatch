<?php

namespace App\Filament\Resources\Solicituds\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SolicitudsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('idSolicitud')
                    ->label('Folio')
                    ->sortable(),

                TextColumn::make('mascota.nombre')
                    ->label('Mascota')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('adoptante.nombre')
                    ->label('Adoptante')
                    ->formatStateUsing(fn ($record): string => trim("{$record?->adoptante?->nombre} {$record?->adoptante?->apellidoPaterno}"))
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->whereHas('adoptante', function (Builder $q) use ($search) {
                            $q->where('nombre', 'like', "%{$search}%")
                                ->orWhere('apellidoPaterno', 'like', "%{$search}%");
                        });
                    }),

                TextColumn::make('estado.nombreEstado')
                    ->label('Estado')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Aprobada' => 'success',
                        'En revisión' => 'warning',
                        'Rechazada' => 'danger',
                        'Cancelada' => 'gray',
                        default => 'info',
                    }),

                TextColumn::make('fechaSolicitud')
                    ->label('Fecha de Solicitud')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                TextColumn::make('usuario.nombre')
                    ->label('Atendido por')
                    ->formatStateUsing(fn ($record): string => trim("{$record?->usuario?->nombre} {$record?->usuario?->apellidoPaterno}")),
            ])
            ->filters([
                SelectFilter::make('idEstadoSolicitud')
                    ->label('Filtrar por Estado')
                    ->relationship('estado', 'nombreEstado'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->authorizeIndividualRecords(),
                ]),
            ])
            ->defaultSort('fechaSolicitud', 'desc');
    }
}