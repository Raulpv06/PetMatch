<?php

namespace App\Filament\Resources\Solicituds\Schemas;

use App\Models\Solicitud;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class SolicitudForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Datos de la Solicitud')
                    ->schema([
                        Select::make('idMascota')
                            ->label('Mascota a Adoptar')
                            ->relationship(
                                name: 'mascota',
                                titleAttribute: 'nombre',
                                modifyQueryUsing: fn (Builder $query, ?Solicitud $record) => $query
                                    ->whereHas('estadoMascota', fn (Builder $q) => $q->whereIn('nombreEstado', ['Disponible', 'En proceso de adopción']))
                                    ->when($record?->idMascota, fn (Builder $q) => $q->orWhere('idMascota', $record->idMascota))
                            )
                            ->getOptionLabelFromRecordUsing(fn ($record): string =>
                                "{$record->nombre} — {$record->raza?->nombreRaza} ({$record->raza?->especie?->nombreEspecie}) | {$record->tamanio} | {$record->edadEstimadaMeses} meses"
                            )
                            ->default(fn () => request()->integer('idMascota') ?: null)
                            ->searchable()
                            ->preload()
                            ->required()
                            ->validationMessages([
                                'required' => 'Debes seleccionar una mascota disponible para iniciar la solicitud.',
                            ]),

                        Select::make('idAdoptante')
                            ->label('Adoptante Solicitante')
                            ->relationship('adoptante', 'nombre')
                            ->getOptionLabelFromRecordUsing(fn ($record): string =>
                                trim("{$record?->nombre} {$record?->apellidoPaterno} {$record?->apellidoMaterno}") . " ({$record?->telefono})"
                            )
                            ->searchable()
                            ->preload()
                            ->required()
                            ->validationMessages([
                                'required' => 'Debes seleccionar al adoptante interesado.',
                            ]),

                        Select::make('idEstadoSolicitud')
                            ->label('Estado de la Solicitud')
                            ->relationship('estado', 'nombreEstado')
                            ->default(1)
                            ->required()
                            ->live()
                            ->validationMessages([
                                'required' => 'Selecciona el estado inicial o actual de la solicitud.',
                            ]),

                        Hidden::make('idUsuario')
                            ->default(fn () => auth()->id()),

                        DateTimePicker::make('fechaSolicitud')
                            ->label('Fecha de Solicitud')
                            ->maxDate(now()) // Bloquea días futuros en el selector visual del navegador
                            ->beforeOrEqual('today')
                            ->default(now())
                            ->required()
                            ->validationMessages([
                                'required' => 'La fecha de solicitud es obligatoria.',
                            ]),

                        Textarea::make('motivoRechazo')
                            ->label('Motivo del Rechazo')
                            ->placeholder('Detalla la razón por la que no procede la solicitud...')
                            ->rows(3)
                            ->visible(fn ($get): bool => (int) $get('idEstadoSolicitud') === 3)
                            ->required(fn ($get): bool => (int) $get('idEstadoSolicitud') === 3)
                            ->validationMessages([
                                'required' => 'Es obligatorio indicar el motivo por el cual se rechaza la solicitud.',
                            ]),

                        DateTimePicker::make('fechaResolucion')
                            ->label('Fecha de Resolución')
                            ->maxDate(now()) // Bloquea días futuros en el selector visual del navegador
                            ->beforeOrEqual('today')
                            ->visible(fn ($get): bool => in_array((int) $get('idEstadoSolicitud'), [2, 3, 4]))
                            ->default(now()),
                    ])->columns(2),
            ]);
    }
}