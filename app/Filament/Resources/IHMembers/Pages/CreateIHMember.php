<?php

namespace App\Filament\Resources\IHMembers\Pages;

use App\Filament\Resources\IHMembers\IHMemberResource;
use App\Utils\GenerateCode;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateIHMember extends CreateRecord
{
    protected static string $resource = IHMemberResource::class;

    // Sobrescribimos las acciones del formulario
    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction(),
            $this->getCreateAnotherFormAction(),

        ];
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Asignar el ID del usuario autenticado al array de datos

        $data['user_id'] = Auth::id();
        $data['codigo_persona'] = GenerateCode::getCode();

        return $data;
    }
}
