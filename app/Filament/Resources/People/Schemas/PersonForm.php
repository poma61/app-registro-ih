<?php

namespace App\Filament\Resources\People\Schemas;

use Filament\Schemas\Schema;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;

class PersonForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // SECCIÓN 1: DATOS PERSONALES
                Section::make('Información')
                    ->description('Ingrese los datos de identificación.')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('nombres')
                                ->required()
                                ->maxLength(100),

                            TextInput::make('apellidos')
                                ->required()
                                ->maxLength(100),

                            TextInput::make('ci')
                                ->label('Cédula (CI)')
                                ->required()
                                ->unique(ignoreRecord: true)
                                ->maxLength(20),

                            TextInput::make('n_celular')
                                ->label('N° celular')
                                ->numeric()
                                ->required()
                                ->prefix('+591')
                                ->maxLength(8),

                            TextInput::make('funcion') // Campo 'Funcion' de la DB
                                ->label('Función / Cargo')
                                ->required(),

                            DatePicker::make('fecha_inicio')
                                ->required()
                                ->maxDate(now()),
                        ]),
                    ]),

                // SECCIÓN 2: DATOS DEL CARGO
                Section::make('Asignación')
                    ->schema([
                        Grid::make(1)->schema([
                            TextInput::make('nombre_concejal')
                                ->label('Concejal Responsable')
                                ->required(),

                            TextInput::make('n_celular_concejal')
                                ->label('N° Celular Concejal')
                                ->numeric()
                                ->prefix('+591')
                                ->maxLength(8),

                        ]),
                    ]),
                Textarea::make('detalles_comunicacion')
                    ->columnSpanFull(),

                Textarea::make('observaciones')
                    ->columnSpanFull(),


                // SECCIÓN 3: FOTOS (REPEATER)
                Section::make('Documentación Fotográfica')
                    ->description('Cargue las fotos del carnet y rostro.')
                    ->schema([
                        Repeater::make('images') // Relación 'images' del modelo Person
                            ->relationship()
                            ->schema([
                                FileUpload::make('path') // Campo 'path' de person_images
                                    ->label('Imagen')
                                    ->image()
                                    ->directory('communication-member-gallery')
                                    ->required()
                                    ->columnSpanFull(),
                            ])
                            ->grid(2)
                            ->defaultItems(1)
                            ->addActionLabel('Agregar foto')
                            ->reorderableWithButtons(),
                    ]),

                Section::make('Credencial')
                    ->schema([
                        FileUpload::make('foto_credencial_path')
                            ->label('Foto Oficial (Editada por Diseñador(a) 500px por 500px)')
                            ->image()
                            ->imageEditor() // Filament trae un editor básico por si necesitan recortar
                            ->directory('communication-member-gallery')
                        //  ->rules(['dimensions:ratio=1/1,min_width=500']) // Obliga a que sea cuadrada y min 500px
                    ])
                    ->visibleOn('edit'), // Solo se mostrará cuando estés en la vista de "Editar"
            ]);
    }
}
