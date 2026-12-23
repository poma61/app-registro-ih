<?php

namespace App\Filament\Resources\People\Schemas;

use Filament\Schemas\Schema;

// Importamos los componentes de Infolist (Vista de lectura)
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Actions\Action;
use Filament\Schemas\Components\Actions;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;


class PersonInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // SECCIÓN 1: DATOS PERSONALES
                Section::make('Información Personal')
                    ->schema([
                        Grid::make(3)->schema([
                            TextEntry::make('nombres')
                                ->label('Nombres'),

                            TextEntry::make('apellidos')
                                ->label('Apellidos'),

                            TextEntry::make('ci')
                                ->label('Cédula (CI)'),

                            TextEntry::make('n_celular')
                                ->label('Celular')
                                ->icon('heroicon-m-phone'),

                            TextEntry::make('funcion')
                                ->label('Cargo / Función')
                                ->badge(), // Se ve bonito como etiqueta

                            TextEntry::make('fecha_inicio')
                                ->label('Fecha de Inicio')
                                ->date('d/m/Y'), // Formato legible
                        ]),
                    ]),

                // SECCIÓN 2: DATOS DEL CARGO / ASIGNACIÓN
                Section::make('Datos de Asignación')
                    ->schema([
                        Grid::make(2)->schema([
                            TextEntry::make('nombre_concejal')
                                ->label('Concejal Responsable'),

                            TextEntry::make('n_celular_concejal')
                                ->label('Celular Concejal')
                                ->icon('heroicon-m-phone'),
                        ]),
                    ]),

                // SECCIÓN 3: DETALLES (Texto largo)
                Section::make('Detalles y Observaciones')
                    ->schema([
                        TextEntry::make('detalles_comunicacion')
                            ->label('Detalles de Comunicación')
                            ->columnSpanFull()
                            ->markdown(), // Si guardas texto enriquecido

                        TextEntry::make('observaciones')
                            ->label('Observaciones')
                            ->columnSpanFull(),
                    ]),

                // SECCIÓN 4: GALERÍA DE FOTOS (REPEATER)
                Section::make('Documentación Fotográfica')
                    ->schema([
                        RepeatableEntry::make('images')
                            ->label('')
                            ->schema([
                                // 1. La Imagen
                                ImageEntry::make('path')
                                    ->hiddenLabel()
                                    ->height(200)
                                    ->width('100%')
                                    ->extraImgAttributes([
                                        'class' => 'object-cover rounded-lg shadow-md mb-2', // mb-2 para dar espacio abajo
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
                                ])->fullWidth(), // Esto hace que el botón ocupe todo el ancho

                                // 3. BLOQUE INFERIOR: Botón DESCARGAR
                                Actions::make([
                                    Action::make('download')
                                        ->icon('heroicon-m-arrow-down-tray')
                                        ->label('Descargar')
                                        ->color('gray')
                                        ->action(fn($record) => Storage::download($record->path)),
                                ])->fullWidth(), // Esto hace que el botón ocupe todo el ancho
                            ])
                            ->grid(2)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
