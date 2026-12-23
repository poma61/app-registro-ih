<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Casts\Attribute;


class IHMember extends Model
{
    use HasUuids, SoftDeletes;

    protected $table = "ih_members";

    protected $fillable = [
        'codigo_persona',
        'nombres',
        'apellidos',
        'ci',
        'fecha_nacimiento',
        'profesion_ocupacion',
        'n_celular',
        'zona',
        'distrito',
        'apoyo_macrodistrito_grupo',
        'nombre_responsable',
        'n_celular_responsable',
        'rol',
        'dias_que_colabora',
        'horarios',
        'eventos_participados',
        'otras_contribuciones',
        'fecha_inicio_ch',
        'partido',
        'recinto_electoral',
        'n_mesa',
        'rec_distrito',
        'rec_macrodistrito',
        'control_electoral',
        'observaciones',
        'cronograma_actividades',
        'foto_credencial_path',
        'user_id',
        'priority',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    protected function diasQueColabora(): Attribute
    {
        return Attribute::make(
            // Al leer de la BD: Si es string, lo convertimos a array separando por comas
            get: fn(?string $value) => $value ? explode(', ', $value) : [],

            // Al guardar en la BD: Si es array, lo unimos con comas
            set: fn($value) => is_array($value) ? implode(', ', $value) : $value,
        );
    }

    // RELACIÓN: Una persona tiene muchas imágenes
    public function images()
    {
        return $this->hasMany(IHMemberImage::class, 'ih_member_id');
    }
} // class
