<?php

namespace App\Filament\Resources\People\Pages;

use App\Filament\Resources\People\PersonResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreatePerson extends CreateRecord
{
    protected static string $resource = PersonResource::class;
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Asignar el ID del usuario autenticado al array de datos
        $data['user_id'] = Auth::id();

        return $data;
    }
}

