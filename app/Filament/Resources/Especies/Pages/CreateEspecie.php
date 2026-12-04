<?php

namespace App\Filament\Resources\Especies\Pages;

use App\Filament\Resources\Especies\EspecieResource;
use Filament\Resources\Pages\CreateRecord;

class CreateEspecie extends CreateRecord
{
    protected static string $resource = EspecieResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Especie registrada en el catálogo.';
    }
}