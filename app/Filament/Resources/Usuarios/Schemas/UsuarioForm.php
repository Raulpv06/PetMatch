<?php

namespace App\Filament\Resources\Usuarios\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UsuarioForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información del Usuario')
                    ->schema([
                        Select::make('idRol')
                            ->label('Rol Asignado')
                            ->relationship('rol', 'nombreRol')
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('nombre')
                            ->label('Nombre')
                            ->required()
                            ->maxLength(120),

                        TextInput::make('apellidoPaterno')
                            ->label('Apellido Paterno')
                            ->required()
                            ->maxLength(120),

                        TextInput::make('apellidoMaterno')
                            ->label('Apellido Materno')
                            ->maxLength(120),

                        TextInput::make('correo')
                            ->label('Correo Electrónico')
                            ->email()
                            ->unique(ignoreRecord: true)
                            ->required(),

                        TextInput::make('contraseña')
                            ->label('Contraseña')
                            ->password()
                            ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $operation): bool => $operation === 'create'),

                        Toggle::make('activo')
                            ->label('Usuario Activo')
                            ->default(true),
                    ])->columns(2),
            ]);
    }
}