<?php

namespace App\Filament\Resources\CredentialIHMembers\Pages;

use App\Filament\Resources\CredentialIHMembers\CredentialIHMemberResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCredentialIHMembers extends ListRecords
{
    protected static string $resource = CredentialIHMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [

        ];
    }
}
