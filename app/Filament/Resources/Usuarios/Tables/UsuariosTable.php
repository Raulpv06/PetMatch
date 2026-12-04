<?php

namespace App\Filament\Resources\Usuarios\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsuariosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('idUsuario')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('nombre')
                    ->label('Nombre Completo')
                    ->formatStateUsing(fn ($record): string => trim("{$record?->nombre} {$record?->apellidoPaterno} {$record?->apellidoMaterno}"))
                    ->searchable(),

                TextColumn::make('correo')
                    ->label('Correo')
                    ->searchable(),

                TextColumn::make('rol.nombreRol')
                    ->label('Rol')
                    ->badge(),

                IconColumn::make('activo')
                    ->boolean()
                    ->label('Activo'),

                TextColumn::make('created_at')
                    ->dateTime('d/m/Y')
                    ->label('Registro'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->successNotificationTitle('Usuario eliminado correctamente.'),
            ]);
    }
}