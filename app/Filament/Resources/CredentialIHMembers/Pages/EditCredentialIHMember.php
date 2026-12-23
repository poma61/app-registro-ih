<?php

namespace App\Filament\Resources\CredentialIHMembers\Pages;

use App\Filament\Resources\CredentialIHMembers\CredentialIHMemberResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditCredentialIHMember extends EditRecord
{
    protected static string $resource = CredentialIHMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [

        ];
    }
}
