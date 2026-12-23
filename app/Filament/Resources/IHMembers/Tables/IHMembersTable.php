<?php

namespace App\Filament\Resources\IHMembers\Tables;

// Asegúrate de usar los namespaces correctos para las acciones de tabla
use Filament\Actions\Action;

use Filament\Actions\EditAction;

use Filament\Actions\ViewAction;

use Filament\Tables\Table;

use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\Select;

class IHMembersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // 2. CÓDIGO (Negrita y copiable)
                TextColumn::make('codigo_persona')
                    ->label('Código')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->color('primary')
                    ->copyable()
                     ->toggleable()
                    ->copyMessage('Código copiado'),

                // 1. NUEVA COLUMNA DE PRIORIDAD
                TextColumn::make('priority')
                    ->label('Participación')
                    ->badge()
                    ->default('sin_asignar')
                    ->formatStateUsing(fn(int|string|null $state): string => match ($state) {
                                1 => 'Participación Alta en Campaña',
                                2 => 'Participación Media en Campaña',
                                3 => 'Participación Baja en Campaña',
                                4 => 'Participación Ninguna',
                                5 => 'Huellas y Participación Alta en Campaña', // 4
                                6 => 'Huellas y Participación Media en Campaña', // 4
                                7 => 'Huellas y Participación Ninguna', // 4
                                8 => 'Solo iso control electoral', // 4
                        'sin_asignar' => 'Sin Verificar',
                    })
                    ->color(fn(int|string|null $state): string => match ($state) {
                        1, '1' => 'success', // Verde
                        2, '2' => 'warning', // Amarillo
                        3, '3' => 'danger',  // Rojo
                        4, '4' => 'danger', // Verde
                        5, '5' => 'success', // Amarillo
                        6, '6' => 'warning',  // Rojo
                        7, '7' => 'danger',  // Rojo
                        8, '8' => 'danger',  // Rojo
                        'sin_asignar' => 'gray',
                    })
                    ->sortable()
                    ->searchable(),

                // 3. DATOS PERSONALES
                TextColumn::make('nombres')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('apellidos')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('ci')
                    ->label('C.I.')
                    ->copyable()
                    ->copyMessage('Copiado')
                    ->toggleable()
                    ->searchable(),

                // 4. CONTACTO
                TextColumn::make('n_celular')
                    ->label('Celular')
                    ->icon('heroicon-m-phone')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Copiado')
                    ->toggleable(),
                    
                    TextColumn::make('profesion_ocupacion')
                    ->label('Profesion Ocupacion')
                    ->searchable()
                    ->toggleable(),

                // 5. ROL Y ASIGNACIÓN
                TextColumn::make('rol')
                    ->label('Rol')
                    ->badge()
                    ->searchable()
                    ->toggleable()
                    ->sortable(),

                TextColumn::make('apoyo_macrodistrito_grupo')
                    ->label('Grupo de Apoyo / Macrodistrito')
                    ->toggleable()
                    ->searchable()
                    ->sortable(),

                TextColumn::make('nombre_responsable')
                    ->label('Responsable de Grupo / Macrodistrito')
                    ->toggleable()
                    ->searchable()
                    ->sortable(),

                TextColumn::make('n_celular_responsable')
                    ->label('Celular Responsable')
                    ->toggleable()
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Copiado')
                    ->sortable(),

                TextColumn::make('fecha_inicio_ch')
                    ->label('Fecha Inicio en ciudad Humana')
                    ->toggleable()
                    ->searchable()
                    ->sortable()
                    ->date('d/m/Y'),

                // 6. DÍAS
                TextColumn::make('dias_que_colabora')
                    ->toggleable()
                    ->label('Días')
                    ->badge()
                    ->separator(','),

                TextColumn::make('horarios')
                    ->toggleable()
                    ->label('Horarios')
            ])
            ->filters([])
            ->recordActions([

                // NUEVO BOTÓN CON MODAL PARA PRIORIDAD
                Action::make('asignar_prioridad')
                    ->label('Participación')
                    ->icon('heroicon-o-flag')
                    ->color('info')
                    ->form([
                        Select::make('priority')
                            ->label('Nivel de Participación')
                            ->options([
                                1 => 'Participación Alta en Campaña',
                                2 => 'Participación Media en Campaña',
                                3 => 'Participación Baja en Campaña',
                                4 => 'Participación Ninguna',
                                5 => 'Huellas y Participación Alta en Campaña', // 4
                                6 => 'Huellas y Participación Media en Campaña', // 4
                                7 => 'Huellas y Participación Ninguna', // 4
                                 8 => 'Solo iso control electoral', // 4
                            ])
                            ->required()
                    ])
                    ->action(function ($record, array $data): void {
                        // Actualiza la base de datos con el valor seleccionado en el modal
                        $record->update([
                            'priority' => $data['priority']
                        ]);
                    }),

                // Action::make('foto_editada')
                //    ->label('Foto editada')
                //    ->icon('heroicon-o-photo')
                //   ->color('success')
                //  ->visible(
                //      fn($record) => $record->foto_credencial_path !== null
                //   ),
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                // BulkActionGroup::make([]),
            ])
            ->defaultSort('id', 'desc');
    }
}
