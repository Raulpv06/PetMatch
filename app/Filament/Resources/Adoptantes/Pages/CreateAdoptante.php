<?php

namespace App\Filament\Resources\Adoptantes\Pages;

use App\Filament\Resources\Adoptantes\AdoptanteResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAdoptante extends CreateRecord
{
    protected static string $resource = AdoptanteResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Adoptante registrado correctamente.';
    }
}