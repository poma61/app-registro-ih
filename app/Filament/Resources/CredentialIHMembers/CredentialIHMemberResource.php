<?php

namespace App\Filament\Resources\CredentialIHMembers;


use App\Filament\Resources\CredentialIHMembers\Pages\ListCredentialIHMembers;
use App\Filament\Resources\CredentialIHMembers\Tables\CredentialIHMembersTable;
use App\Models\IHMember;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class CredentialIHMemberResource extends Resource
{
    protected static ?string $model = IHMember::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nombres';

    // 1. EL GRUPO: Esto crea la carpeta desplegable en el menú
    protected static string|UnitEnum|null $navigationGroup = 'Registro Equipos / IH';

    // 2. Nombre en PLURAL (para el título de la lista y el menú lateral)
    protected static ?string $pluralModelLabel = 'Registro Equipos / IH / Credencial';

    // 2. LA ETIQUETA: Para que no diga el nombre del modelo, sino algo claro
    protected static ?string $navigationLabel = 'Credenciales';

    // 3. EL ORDEN: Le decimos que aparezca en segundo lugar dentro del grupo
    protected static ?int $navigationSort = 2;


    public static function table(Table $table): Table
    {
        return CredentialIHMembersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCredentialIHMembers::route('/'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

} // class
