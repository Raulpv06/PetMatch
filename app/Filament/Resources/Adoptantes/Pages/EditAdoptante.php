<?php

namespace App\Filament\Resources\Adoptantes\Pages;

use App\Filament\Resources\Adoptantes\AdoptanteResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAdoptante extends EditRecord
{
    protected static string $resource = AdoptanteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->successNotificationTitle('Adoptante eliminado del registro.'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Datos del adoptante actualizados.';
    }
}