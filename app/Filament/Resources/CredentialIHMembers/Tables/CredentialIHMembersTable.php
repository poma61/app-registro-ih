<?php

namespace App\Filament\Resources\CredentialIHMembers\Tables;

use Filament\Actions\Action;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class CredentialIHMembersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->recordUrl(null) // para que al hacer click no vaya a editar
            // Esto oculta de la tabla a todos los que tengan 'tu_campo' en null
            ->modifyQueryUsing(fn(Builder $query) => $query->whereNotNull('foto_credencial_path'))
            ->columns([
                TextColumn::make('codigo_persona')
                    ->label('Código')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->color('primary')
                    ->copyable()
                    ->copyMessage('Código copiado'),

                TextColumn::make('nombres')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('apellidos')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('ci')
                    ->label('C.I.')
                    ->copyable()
                    ->copyMessage('CI Copiado')
                    ->toggleable()
                    ->searchable(),

                TextColumn::make('n_celular')
                    ->label('Celular')
                    ->icon('heroicon-m-phone')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('N° de celular Copiado')
                    ->toggleable(),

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
            ])
            ->filters([])
            ->recordActions([
                Action::make('generar_credencial_imagen')
                    ->label('Generar Credencial | Imagen')
                    ->button()
                    ->icon('heroicon-o-photo')
                    ->color('info')
                    ->modalHeading(fn($record) => 'Credencial de ' . $record->nombres)
                    ->modalWidth('3xl') // Más ancho para que quepan las dos imágenes
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Cerrar')
                    // 1. HTML con Flexbox para ponerlas lado a lado
                    ->modalContent(fn($record) => new HtmlString('
                        <div style="display: flex; gap: 20px; justify-content: center; align-items:center; padding: 10px; flex-wrap: wrap; ">
                            <div style="text-align: center;  min-width: 300px;">
                                <p style="margin-bottom: 10px; font-weight: bold; color: gray;">Frente</p>
                                <img
                                    src="' . route('n-credential-generator', [$record->uuid, 'front-image']) . '"
                                    style="max-width: 100%; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); height: 60vh;"
                                    alt="Frente"
                                >
                            </div>

                            <div style="text-align: center; min-width: 300px;">
                                <p style="margin-bottom: 10px; font-weight: bold; color: gray; text-center">Reverso</p>
                                <img
                                    src="' . route('n-credential-generator', [$record->uuid, 'back-image']) . '"
                                    style="max-width: 100%; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); height: 60vh;"
                                    alt="Reverso"
                                >
                            </div>
                        </div>
                    '))

                    // 2. Dos botones de descarga en el footer
                    ->extraModalFooterActions(fn($record) => [
                        Action::make('descargar_frente')
                            ->label('Descargar Frente')
                            ->icon('heroicon-o-arrow-down-tray')
                            ->color('primary')
                            ->url(route('n-credential-generator', [$record->uuid, 'front-download'])),

                        Action::make('descargar_reverso')
                            ->label('Descargar Reverso')
                            ->icon('heroicon-o-arrow-down-tray')
                            ->color('gray')
                            ->url(route('n-credential-generator', [$record->uuid, 'back-download'])),
                    ])
                    ->visible(
                        fn($record) =>
                        Auth::user()->id === 1 && $record->foto_credencial_path !== null
                    ),

                Action::make('imprimir_credencial')
                    ->label('Generar Credencial | PDF')
                    ->button()
                    ->icon('heroicon-o-identification')
                    ->color('success')
                    // 1. Configuramos el diseño del modal
                    ->modalHeading(fn($record) => 'Credencial de ' . $record->nombres)
                    ->modalWidth('5xl') // Hacemos el modal grande para que el PDF se lea bien
                    ->modalSubmitAction(false) // Ocultamos el botón "Confirmar" porque solo estamos visualizando
                    ->modalCancelActionLabel('Cerrar')

                    // 2. Inyectamos el HTML con el iframe apuntando a tu ruta
                    ->modalContent(fn($record) => new HtmlString('
                        <div style="height: 75vh;">
                            <iframe
                                src="' . route('n-credential-generator', [$record->uuid, 'pdf']) . '#zoom=30"
                                width="100%"
                                height="100%"
                                style="border: none; border-radius: 8px;">
                            </iframe>
                        </div>
                    '))
                    // Ocultar el botón si la persona no tiene foto subida aún
                    ->visible(fn ($record) => Auth::user()->id === 1),
            ])
            ->toolbarActions([])
            ->defaultSort('id', 'desc');
    }
}
