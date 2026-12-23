<?php

namespace App\Filament\Resources\IHMembers\Schemas;

use Filament\Schemas\Schema;

// Importamos los componentes específicos para mostrar información (Infolists)
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Actions\Action;
use Filament\Schemas\Components\Actions;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

class IHMemberInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                // --- SECCIÓN 1: DATOS PERSONALES ---
                Section::make('Información Personal')
                    ->schema([
                        Grid::make(3)->schema([
                            TextEntry::make('codigo_persona')
                                ->label('Código')
                                ->weight('bold')
                                ->copyable(),

                            TextEntry::make('ci')
                                ->label('Cédula (CI)'),

                            TextEntry::make('fecha_nacimiento')
                                ->label('Fecha Nacimiento')
                                ->date('d/m/Y'),
                        ]),

                        Grid::make(2)->schema([
                            TextEntry::make('nombres'),
                            TextEntry::make('apellidos'),
                        ]),

                        Grid::make(2)->schema([
                            TextEntry::make('n_celular')
                                ->label('Celular / Whatsapp')
                                ->icon('heroicon-m-phone')
                                ->url(fn($state) => "tel:{$state}")
                                ->color('primary'),

                            TextEntry::make('profesion_ocupacion')
                                ->label('Profesión / Ocupación'),
                        ]),
                    ]),

                // --- SECCIÓN 2: UBICACIÓN ---
                Section::make('Otros Datos Personales')
                    ->schema([
                        Grid::make(3)->schema([
                            TextEntry::make('zona'),
                            TextEntry::make('distrito'),
                            TextEntry::make('partido')
                                ->label('Partido Político'),
                        ]),
                    ]),

                // --- NUEVA SECCIÓN: DATOS DE VOTACIÓN (Agregada) ---
                Section::make('Datos de Votación')
                    ->schema([
                        Grid::make(2)->schema([
                            TextEntry::make('recinto_electoral')
                                ->label('Recinto Electoral'),

                            TextEntry::make('n_mesa')
                                ->label('N° Mesa'),

                            TextEntry::make('rec_distrito')
                                ->label('Distrito'),

                            TextEntry::make('rec_macrodistrito')
                                ->label('Macrodistrito'),
                        ]),

                        TextEntry::make('control_electoral')
                            ->label('¿Puede realizar CONTROL ELECTORAL?')
                            ->badge()
                            ->color(fn(string $state): string => match ($state) {
                                'SI' => 'success',
                                'NO' => 'danger',
                                default => 'gray',
                            }),
                    ]),

                // --- SECCIÓN 3: ASIGNACIÓN ---
                Section::make('Asignación')
                    ->schema([
                        Grid::make(2)->schema([
                            TextEntry::make('apoyo_macrodistrito_grupo')
                                ->label('Grupo / Macrodistrito'),
                            TextEntry::make('rol')
                                ->label('Rol')
                        ]),

                        Grid::make(2)->schema([
                            TextEntry::make('fecha_inicio_ch')
                                ->label('Fecha Inicio')
                                ->date('d/m/Y'),
                        ]),

                        Grid::make(2)->schema([
                            TextEntry::make('nombre_responsable')
                                ->label('Responsable a cargo'),

                            TextEntry::make('n_celular_responsable')
                                ->label('Celular Responsable')
                                ->icon('heroicon-m-phone'),
                        ]),
                    ]),

                // --- SECCIÓN 4: DISPONIBILIDAD ---
                Section::make('Disponibilidad y Horarios')
                    ->schema([
                        Grid::make(2)->schema([
                            TextEntry::make('dias_que_colabora')
                                ->label('Días de Colaboración')
                                ->badge()
                                ->color('success'),

                            TextEntry::make('horarios')
                                ->label('Horario')
                                ->icon('heroicon-m-clock'),
                        ]),
                    ]),

                // --- SECCIÓN 5: TERRITORIO ---
                Section::make("Territorio")
                    ->schema([
                        TextEntry::make('eventos_participados')
                            ->markdown()
                            ->columnSpanFull(),

                        TextEntry::make('otras_contribuciones')
                            ->markdown()
                            ->columnSpanFull(),

                        TextEntry::make('cronograma_actividades')
                            ->markdown()
                            ->columnSpanFull(),

                        TextEntry::make('observaciones')
                            ->markdown()
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                // --- SECCIÓN 6: FOTOS ---
                Section::make('Galeria de Imagenes')
                    ->schema([
                        RepeatableEntry::make('images')
                            ->label('')
                            ->schema([
                                // 1. La Imagen
                                ImageEntry::make('path')
                                    ->hiddenLabel()
                                    ->extraImgAttributes([
                                        'class' => 'object-cover rounded-lg shadow-md mb-2',
                                        'loading' => 'lazy',
                                    ]),

                                // 2. BLOQUE SUPERIOR: Botón VER
                                Actions::make([
                                    Action::make('view')
                                        ->icon('heroicon-m-eye')
                                        ->label('Ver')
                                        ->color('info')
                                        ->modalWidth('xl')
                                        ->modalHeading('Vista Previa')
                                        ->modalSubmitAction(false)
                                        ->modalCancelAction(fn($action) => $action->label('Cerrar'))
                                        ->modalContent(fn($record) => new HtmlString('
                                                        <div style="width: 100%; display: flex; justify-content: center; align-items: center;">
                                                            <img
                                                                src="' . Storage::url($record->path) . '"
                                                                style="
                                                                max-height: 60vh;
                                                                width: auto;
                                                                object-fit: contain;
                                                                border-radius: 0.5rem;
                                                                "
                                                                alt="Vista previa"
                                                            >
                                                        </div>
                                                 ')),
                                ])->fullWidth(),

                                // 3. BLOQUE INFERIOR: Botón DESCARGAR
                                Actions::make([
                                    Action::make('download')
                                        ->icon('heroicon-m-arrow-down-tray')
                                        ->label('Descargar')
                                        ->color('gray')
                                        ->action(fn($record) => Storage::download($record->path)),
                                ])->fullWidth(),
                            ])
                            ->grid(2)
                            ->columnSpanFull(),
                    ]),

                // --- NUEVA SECCIÓN 7: CREDENCIAL (Agregada) ---
                Section::make('Credencial')
                    ->visible(fn($record) => $record && $record->foto_credencial_path !== null)
                    ->schema([
                        ImageEntry::make('foto_credencial_path')
                            ->label('Foto Oficial (Editada por Diseñador)')
                            ->size(200),
                        // 2. BLOQUE SUPERIOR: Botón VER
                        Actions::make([
                            Action::make('view')
                                ->icon('heroicon-m-eye')
                                ->label('Ver')
                                ->color('info')
                                ->modalWidth('xl')
                                ->modalHeading('Vista Previa')
                                ->modalSubmitAction(false)
                                ->modalCancelAction(fn($action) => $action->label('Cerrar'))
                                ->modalContent(fn($record) => new HtmlString('
                                                        <div style="width: 100%; display: flex; justify-content: center; align-items: center;">
                                                            <img
                                                                src="' . Storage::url($record->foto_credencial_path) . '"
                                                                style="
                                                                max-height: 60vh;
                                                                width: auto;
                                                                object-fit: contain;
                                                                border-radius: 0.5rem;
                                                                "
                                                                alt="Vista previa"
                                                            >
                                                        </div>
                                                 ')),
                        ])->fullWidth(),
                        // 3. BLOQUE INFERIOR: Botón DESCARGAR
                        Actions::make([
                            Action::make('download')
                                ->icon('heroicon-m-arrow-down-tray')
                                ->label('Descargar')
                                ->color('gray')
                                ->action(fn($record) => Storage::download($record->foto_credencial_path)),
                        ])->fullWidth(),
                    ]),
            ]);
    }
}
