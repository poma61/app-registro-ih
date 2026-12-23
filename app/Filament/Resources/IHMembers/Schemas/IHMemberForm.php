<?php

namespace App\Filament\Resources\IHMembers\Schemas;

use App\Models\ElectoralPrecinct;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Model;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class IHMemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                // --- SECCIÓN 1: DATOS PERSONALES ---
                Section::make('Información Personal')
                    ->description('Datos de identificación del miembro.')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('nombres')
                                ->required()
                                ->maxLength(100),

                            TextInput::make('apellidos')
                                ->required()
                                ->maxLength(100),
                        ]),
                        Grid::make(2)->schema([
                            TextInput::make('ci')
                                ->label('Cédula (CI)')
                                ->required()
                                ->unique(ignoreRecord: true)
                                ->maxLength(20),

                            DatePicker::make('fecha_nacimiento')
                                ->label('Fecha Nacimiento')
                                ->required(),
                        ]),

                        Grid::make(2)->schema([
                            TextInput::make('n_celular')
                                ->label('Celular / Whatsapp')
                                ->tel()
                                ->prefix('+591')
                                ->required()
                                ->maxLength(15),

                            TextInput::make('profesion_ocupacion')
                                ->label('Profesión / Ocupación')
                                ->maxLength(255)
                                ->required(),
                        ]),

                    ]),

                // --- SECCIÓN 2: UBICACIÓN ---
                Section::make('Otros Datos Personales')
                    ->schema([
                        TextInput::make('zona')->label("Zona / Domicilio")->required(),
                        TextInput::make('distrito')->required(),
                        TextInput::make('partido')->required(),
                    ]),

                Section::make('Datos de Votación')
                    ->schema([
                        Select::make('recinto_electoral')
                            ->label('Recinto Electoral')
                            ->options(function (Get $get) {
                                // 1. Obtenemos el catálogo de la base de datos como un array
                                $opciones = ElectoralPrecinct::query()->pluck('recinto', 'recinto')->toArray();

                                // 2. Obtenemos el valor que el usuario tiene seleccionado actualmente en el formulario
                                $valorActual = $get('recinto_electoral');

                                // 3. Si hay un valor y no está en el catálogo (es decir, lo agregó manual),
                                // lo agregamos a la lista de opciones permitidas al vuelo.
                                if ($valorActual && !isset($opciones[$valorActual])) {
                                    $opciones[$valorActual] = $valorActual;
                                }

                                return $opciones;
                            })
                            ->searchable()
                            ->helperText('Utilice el botón "+" para agregar manualmente SOLO si la persona vota en otra ciudad / departamento o localidad. Todos los recintos de La Paz ya están en la lista.')
                            ->live()
                            // 1. Botón "+" que abre un modal, ideal para los "casos extremos"
                            ->createOptionForm([
                                TextInput::make('nuevo_nombre')
                                    ->label('Nombre del Recinto (Manual)')
                                    ->helperText('Ejemplo: "U.E. San Marcos II - El Alto". Por favor, incluya la ciudad o municipio al lado del nombre.')
                                    ->required(),
                                TextInput::make('nuevo_distrito')
                                    ->label('Distrito'),

                                TextInput::make('nuevo_macrodistrito')
                                    ->label('Macrodistrito'),

                            ])
                            // 2. La magia: NO usamos Recinto::create(). Solo pasamos los datos.
                            ->createOptionUsing(function (array $data, Set $set) {
                                // Llenamos los campos de distrito y macrodistrito en el formulario de fondo
                                $set('rec_distrito', $data['nuevo_distrito']);
                                $set('rec_macrodistrito', $data['nuevo_macrodistrito']);

                                // Retornamos el texto para que el Select lo adopte como seleccionado
                                return $data['nuevo_nombre'];
                            })
                            ->afterStateUpdated(function (Set $set, ?string $state) {
                                if (blank($state)) {
                                    $set('rec_distrito', null);
                                    $set('rec_macrodistrito', null);
                                    return;
                                }

                                $recinto = ElectoralPrecinct::where('recinto', $state)->first();

                                // Si viene del catálogo, autocompleta.
                                // Si viene del modal (caso extremo), esto se ignora porque los datos ya se pasaron arriba.
                                if ($recinto) {
                                    $set('rec_distrito', $recinto->distrito);
                                    $set('rec_macrodistrito', $recinto->macrodistrito);
                                }
                            }),


                        TextInput::make('rec_distrito')
                            ->label('Distrito')
                            ->readOnly(),
                        TextInput::make('rec_macrodistrito')
                            ->label('Macrodistrito')
                            ->readOnly(),

                        TextInput::make('n_mesa')
                            ->label('N° Mesa')
                            ->maxLength(4)
                            ->required()
                            ->numeric(),

                        Radio::make('control_electoral')
                            ->label('¿Puede realizar CONTROL ELECTORAL?')
                            ->options([
                                'SI' => 'SI',
                                'NO' => 'NO',
                            ])
                            ->required()
                            ->inline(),

                    ]),

                // --- SECCIÓN 3: ASIGNACIÓN ---
                Section::make('Asignación')
                    ->schema([
                        Grid::make(1)->schema([
                            TextInput::make('apoyo_macrodistrito_grupo')
                                ->label('Grupo de Apoyo / Macrodistrito / Concejal')
                                ->required(),
                            TextInput::make('rol')
                                ->label('Rol')
                                ->required(),

                        ]),
                        DatePicker::make('fecha_inicio_ch')
                            ->label('Fecha Inicio en Ciudad Humana')
                            ->required(),
                        Grid::make(2)->schema([
                            TextInput::make('nombre_responsable')
                                ->required()
                                ->label('Responsable a cargo'),
                            TextInput::make('n_celular_responsable')
                                ->label('Celular Responsable')
                                ->required(),
                        ]),
                    ]),

                // --- SECCIÓN 4: DETALLES (AQUÍ ESTÁ LA LÓGICA PERSONALIZADA) ---
                Section::make('Disponibilidad y Horarios')
                    ->schema([
                        Grid::make(1)->schema([
                            CheckboxList::make('dias_que_colabora')
                                ->label('Días de colaboración')
                                ->options([
                                    'Lunes' => 'Lunes',
                                    'Martes' => 'Martes',
                                    'Miércoles' => 'Miércoles',
                                    'Jueves' => 'Jueves',
                                    'Viernes' => 'Viernes',
                                    'Sábado' => 'Sábado',
                                    'Domingo' => 'Domingo',
                                ])
                                ->columns(3)
                                ->gridDirection('row')
                                ->required()
                                ->bulkToggleable(),

                            Grid::make(1)->schema([
                                // Campo Oculto (Guarda el valor real en la BD, ej: "08:00 - 18:00")
                                Hidden::make('horarios')
                                    ->default('08:00 - 18:00'),

                                Grid::make(2)->schema([
                                    // Selector HORA INICIO (Virtual)
                                    TimePicker::make('hora_inicio_temp')
                                        ->label('Hora Inicio')
                                        ->seconds(false)
                                        ->live() // Reactivo
                                        ->required()
                                        ->dehydrated(false) // No guardar este campo en BD
                                        ->afterStateHydrated(function (TimePicker $component, ?Model $record) {
                                            // Leer BD y poner valor en el picker
                                            if ($record && $record->horarios) {
                                                $parts = explode('-', $record->horarios);
                                                $component->state(trim($parts[0] ?? ''));
                                            }
                                        })
                                        ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                            // Actualizar campo oculto al cambiar
                                            $fin = $get('hora_fin_temp') ?? '00:00';
                                            $set('horarios', $state . ' - ' . $fin);
                                        }),

                                    // Selector HORA FIN (Virtual)
                                    TimePicker::make('hora_fin_temp')
                                        ->label('Hora Fin')
                                        ->required()
                                        ->seconds(false)
                                        ->live() // Reactivo
                                        ->dehydrated(false) // No guardar este campo en BD
                                        ->afterStateHydrated(function (TimePicker $component, ?Model $record) {
                                            // Leer BD y poner valor en el picker
                                            if ($record && $record->horarios) {
                                                $parts = explode('-', $record->horarios);
                                                $component->state(trim($parts[1] ?? ''));
                                            }
                                        })
                                        ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                            // Actualizar campo oculto al cambiar
                                            $inicio = $get('hora_inicio_temp') ?? '00:00';
                                            $set('horarios', $inicio . ' - ' . $state);
                                        }),
                                ]),
                            ]),
                        ]),
                    ]),

                Section::make("Territorio")
                    ->schema([
                        Textarea::make('eventos_participados')
                            ->required()
                            ->placeholder("- Texto 1\n- Texto 2")
                            ->helperText('Escribe cada evento en una nueva línea, iniciando con un guion y un espacio ("- ").')
                            ->columnSpanFull(),
                        Textarea::make('otras_contribuciones')
                            ->placeholder("- Texto 1\n- Texto 2")
                            ->helperText('Escribe cada contribución en una nueva línea, iniciando con un guion y un espacio ("- ").')
                            ->columnSpanFull(),
                        Textarea::make('cronograma_actividades')
                            ->placeholder("- Texto 1\n- Texto 2")
                            ->helperText('Escribe cada actividad en una nueva línea, iniciando con un guion y un espacio ("- ").')
                            ->required()
                            ->columnSpanFull(),
                        Textarea::make('observaciones')
                            ->placeholder("- Texto 1\n- Texto 2")
                            ->helperText('Escribe cada observación en una nueva línea, iniciando con un guion y un espacio ("- ").')
                            ->columnSpanFull(),
                    ])
                    ->columns(1) // Fuerza una sola columna interna
                    ->columnSpanFull(), // IMPORTANTE: Ocupa todo el ancho de la pantalla

                // --- SECCIÓN 5: FOTOS ---
                Section::make('Galería de Imágenes')
                    ->schema([
                        Repeater::make('images')
                            ->helperText('Subir las siguientes imágenes: rostro, carnet anverso y reverso, captura de pantalla www.yoparticipo.oep.org.bo con los datos de la persona. Puede subir otras imágenes que crea que sea necesario.')
                            ->label("Imágenes")
                            ->relationship()
                            ->schema([
                                FileUpload::make('path')
                                    ->label('Imagen')
                                    ->image()
                                    ->directory('ih-members-gallery') // Carpeta en storage/app/public
                                    ->required()
                                    ->imageEditor()
                                    ->columnSpanFull(),
                            ])
                            ->grid(2)
                            ->defaultItems(1)
                            ->addActionLabel('Agregar Imagen')
                            ->reorderableWithButtons(),
                    ]),

                Section::make('Credencial')
                    ->schema([
                        FileUpload::make('foto_credencial_path')
                            ->label('Foto Oficial (Editada por Diseñador(a) 500px por 500px)')
                            ->image()
                            ->imageEditor() // Filament trae un editor básico por si necesitan recortar
                            ->directory('ih-members-gallery')
                            ->rules(['dimensions:ratio=1/1,min_width=500']) // Obliga a que sea cuadrada y min 500px

                    ])
                    ->visibleOn('edit'), // Solo se mostrará cuando estés en la vista de "Editar"
            ]);
    }
}
