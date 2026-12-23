<?php

namespace App\Filament\Resources\IHMembers\Pages;

use App\Filament\Resources\IHMembers\IHMemberResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListIHMembers extends ListRecords
{
    protected static string $resource = IHMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
