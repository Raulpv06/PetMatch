<?php

namespace App\Filament\Resources\Solicituds\Pages;

use App\Filament\Resources\Solicituds\SolicitudResource;
use App\Models\EstadoMascota;
use App\Models\SeguimientoSolicitud;
use App\Models\Solicitud;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSolicitud extends EditRecord
{
    protected static string $resource = SolicitudResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->successNotificationTitle('Solicitud eliminada correctamente.'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Estado de la solicitud actualizado.';
    }

    protected function afterSave(): void
    {
        /** @var Solicitud $solicitud */
        $solicitud = $this->getRecord();
        $usuarioId = auth()->id() ?? $solicitud->idUsuario;
        $estadoId  = (int) $solicitud->idEstadoSolicitud;

        // 1. Registrar movimiento en bitácora (R13)
        SeguimientoSolicitud::create([
            'idSolicitud'       => $solicitud->idSolicitud,
            'idEstadoSolicitud' => $estadoId,
            'idUsuario'         => $usuarioId,
            'fechaCambio'       => now(),
            'notas'             => $estadoId === 3 && filled($solicitud->motivoRechazo)
                ? 'Solicitud rechazada. Motivo: ' . $solicitud->motivoRechazo
                : 'Actualización de estado procesada desde el panel administrativo.',
        ]);

        if (! $solicitud->mascota) {
            return;
        }

        // 2. Si se aprueba (2): mascota -> Adoptado y cancelar demás solicitudes activas (RN09)
        if ($estadoId === 2) {
            $estadoAdoptado = EstadoMascota::where('nombreEstado', 'Adoptado')->first();

            if ($estadoAdoptado) {
                $solicitud->mascota->update(['idEstadoMascota' => $estadoAdoptado->idEstadoMascota]);
            }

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

            return;
        }

        // 3. Si se rechaza (3) o cancela (4): si no quedan solicitudes en revisión, vuelve a Disponible (RN10)
        if (in_array($estadoId, [3, 4])) {
            $tieneActivas = Solicitud::where('idMascota', $solicitud->idMascota)
                ->where('idEstadoSolicitud', 1)
                ->exists();

            if (! $tieneActivas && $solicitud->mascota->estadoMascota?->nombreEstado !== 'Adoptado') {
                $estadoDisponible = EstadoMascota::where('nombreEstado', 'Disponible')->first();

                if ($estadoDisponible) {
                    $solicitud->mascota->update(['idEstadoMascota' => $estadoDisponible->idEstadoMascota]);
                }
            }
        }
    }
}