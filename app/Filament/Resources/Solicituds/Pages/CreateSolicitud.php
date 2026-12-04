<?php

namespace App\Filament\Resources\Solicituds\Pages;

use App\Filament\Resources\Solicituds\SolicitudResource;
use App\Models\EstadoMascota;
use App\Models\SeguimientoSolicitud;
use App\Models\Solicitud;
use Filament\Resources\Pages\CreateRecord;

class CreateSolicitud extends CreateRecord
{
    protected static string $resource = SolicitudResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Solicitud de adopción registrada correctamente.';
    }

    protected function afterCreate(): void
    {
        /** @var Solicitud $solicitud */
        $solicitud = $this->getRecord();
        $usuarioId = auth()->id() ?? $solicitud->idUsuario;

        // 1. Registrar bitácora inicial (R13)
        SeguimientoSolicitud::create([
            'idSolicitud'       => $solicitud->idSolicitud,
            'idEstadoSolicitud' => $solicitud->idEstadoSolicitud,
            'idUsuario'         => $usuarioId,
            'fechaCambio'       => now(),
            'notas'             => 'Solicitud registrada en el sistema.',
        ]);

        // 2. Actualizar estado de la mascota según el estado inicial de la solicitud (RN02 / RN09)
        if (! $solicitud->mascota) {
            return;
        }

        if ((int) $solicitud->idEstadoSolicitud === 1) {
            $estadoProceso = EstadoMascota::where('nombreEstado', 'En proceso de adopción')->first();

            if ($estadoProceso) {
                $solicitud->mascota->update(['idEstadoMascota' => $estadoProceso->idEstadoMascota]);
            }
        } elseif ((int) $solicitud->idEstadoSolicitud === 2) {
            $estadoAdoptado = EstadoMascota::where('nombreEstado', 'Adoptado')->first();

            if ($estadoAdoptado) {
                $solicitud->mascota->update(['idEstadoMascota' => $estadoAdoptado->idEstadoMascota]);
            }

            // Cancelar otras solicitudes en revisión para la misma mascota (RN09)
            $otrasActivas = Solicitud::where('idMascota', $solicitud->idMascota)
                ->where('idSolicitud', '!=', $solicitud->idSolicitud)
                ->where('idEstadoSolicitud', 1)
                ->get();

            foreach ($otrasActivas as $otra) {
                $otra->update([
                    'idEstadoSolicitud' => 4,
                    'fechaResolucion'   => now(),
                ]);

                SeguimientoSolicitud::create([
                    'idSolicitud'       => $otra->idSolicitud,
                    'idEstadoSolicitud' => 4,
                    'idUsuario'         => $usuarioId,
                    'fechaCambio'       => now(),
                    'notas'             => 'Cancelada automáticamente por adopción previa aprobada (Folio #' . $solicitud->idSolicitud . ').',
                ]);
            }
        }
    }
}