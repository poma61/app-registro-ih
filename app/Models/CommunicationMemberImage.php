<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class CommunicationMemberImage extends Model
{
    use HasUuids;
    use SoftDeletes;
    protected $fillable = [
        'path',
        'communication_member_id',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    // RELACIÓN: Una imagen pertenece a una persona
    public function comunicationMember()
    {
        return $this->belongsTo(CommunicationMember::class, 'communication_member_id');
    }
} // class
