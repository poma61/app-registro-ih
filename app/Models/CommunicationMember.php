<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

use Illuminate\Database\Eloquent\Model;

class CommunicationMember extends Model
{
    use HasUuids;
    use SoftDeletes;

    protected $fillable = [
        'nombres',
        'apellidos',
        'ci',
        'n_celular',
        'nombre_concejal',
        'n_celular_concejal',
        'funcion',
        'fecha_inicio',
        'detalles_comunicacion',
        'observaciones',
        'foto_credencial_path',
        'user_id',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    // RELACIÓN: Una persona tiene muchas imágenes
    public function images()
    {
        return $this->hasMany(CommunicationMemberImage::class, 'communication_member_id');
    }
}
