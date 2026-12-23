<?php

namespace App\Filament\Resources\People\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Table;
// Agregamos solo las importaciones de las columnas
use Filament\Tables\Columns\TextColumn;


class PeopleTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // 2. Nombre Completo
                TextColumn::make('nombres')
                    ->label('Nombres')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('apellidos')
                    ->label('Apellidos')
                    ->searchable()
                    ->sortable(),

                // 3. Documento de Identidad
                TextColumn::make('ci')
                    ->label('C.I.')
                    ->badge()
                    ->searchable()
                    ->copyable(),

                // 4. Cargo (Tal cual tu base de datos 'Funcion')
                TextColumn::make('nombre_concejal')
                    ->label('Concejal')
                    ->searchable(),

                // 5. Contacto
                TextColumn::make('n_celular')
                    ->label('N° Celular')
                    ->badge()
                    ->icon('heroicon-m-phone')
                    ->searchable(),

                // 6. Fecha Inicio (Opcional, útil para RRHH)
                TextColumn::make('fecha_inicio')
                    ->label('Fecha Inicio')
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true), // Oculto por defecto para no saturar
            ])
            ->filters([

            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                ]),
            ]);
    }
}
