<?php

namespace App\Filament\Resources\Adoptantes;

use App\Filament\Resources\Adoptantes\Pages\CreateAdoptante;
use App\Filament\Resources\Adoptantes\Pages\EditAdoptante;
use App\Filament\Resources\Adoptantes\Pages\ListAdoptantes;
use App\Filament\Resources\Adoptantes\Schemas\AdoptanteForm;
use App\Filament\Resources\Adoptantes\Tables\AdoptantesTable;
use App\Models\Adoptante;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AdoptanteResource extends Resource
{
    protected static ?string $model = Adoptante::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;
    protected static string|UnitEnum|null $navigationGroup = 'Gestión del Refugio';

    protected static ?string $modelLabel = 'Adoptante';
    protected static ?string $pluralModelLabel = 'Adoptantes';

    public static function form(Schema $schema): Schema
    {
        return AdoptanteForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AdoptantesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAdoptantes::route('/'),
            'create' => CreateAdoptante::route('/create'),
            'edit' => EditAdoptante::route('/{record}/edit'),
        ];
    }
}