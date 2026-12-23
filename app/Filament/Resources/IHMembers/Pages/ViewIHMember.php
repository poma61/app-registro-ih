<?php

namespace App\Filament\Resources\IHMembers\Pages;

use App\Filament\Resources\IHMembers\IHMemberResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewIHMember extends ViewRecord
{
    protected static string $resource = IHMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
