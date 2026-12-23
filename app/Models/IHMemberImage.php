<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class IHMemberImage extends Model
{
    use HasUuids, SoftDeletes;

    protected $table = "ih_member_images";

    protected $fillable = [
        'path',
        'ih_member_id',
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
    public function ihMember()
    {
        return $this->belongsTo(IHMember::class, 'ih_member_id');
    }

} // class
