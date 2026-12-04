<?php

namespace App\Filament\Resources\Razas\Pages;

use App\Filament\Resources\Razas\RazaResource;
use Filament\Resources\Pages\CreateRecord;

class CreateRaza extends CreateRecord
{
    protected static string $resource = RazaResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Raza registrada en el catálogo.';
    }
}