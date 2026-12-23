<?php

namespace App\Filament\Resources\IHMembers;

use App\Filament\Resources\IHMembers\Pages\CreateIHMember;
use App\Filament\Resources\IHMembers\Pages\EditIHMember;
use App\Filament\Resources\IHMembers\Pages\ListIHMembers;
use App\Filament\Resources\IHMembers\Pages\ViewIHMember;
use App\Filament\Resources\IHMembers\Schemas\IHMemberForm;
use App\Filament\Resources\IHMembers\Schemas\IHMemberInfolist;
use App\Filament\Resources\IHMembers\Tables\IHMembersTable;
use App\Models\IHMember;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class IHMemberResource extends Resource
{
    protected static ?string $model = IHMember::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nombres';

    // 1. Nombre en SINGULAR (para el botón "Crear miembro", "Editar miembro")
    protected static ?string $modelLabel = 'Registro';

    // 2. Nombre en PLURAL (para el título de la lista y el menú lateral)
    protected static ?string $pluralModelLabel = 'Registro Equipos / IH';

    // agregar
    protected static string|UnitEnum|null $navigationGroup = 'Registro Equipos / IH';

    protected static ?string $navigationLabel = 'Registros';

    // EL ORDEN: Le decimos que aparezca en primer lugar
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return IHMemberForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return IHMemberInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return IHMembersTable::configure($table);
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
            'index' => ListIHMembers::route('/'),
            'create' => CreateIHMember::route('/create'),
            'view' => ViewIHMember::route('/{record}'),
            'edit' => EditIHMember::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
    
}
