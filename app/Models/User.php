<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Filament\Panel;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasUuids, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

      public function uniqueIds(): array
    {
        return ['uuid'];
    }

      public function getRouteKeyName(): string
    {
        return 'uuid';
    }

     // Para filament
    public function canAccessPanel(Panel $panel): bool
    {
        // OPCIÓN A: Permitir solo si el email es específico (Recomendado)
      //  return $this->email === 'admin@gmail.com';

        // OPCIÓN B: Permitir si el usuario tiene verificado el email
        // return $this->hasVerifiedEmail() && str_ends_with($this->email, '@tudominio.com');

        // OPCIÓN C: Permitir a TODOS (Solo úsalo si ya tienes otra capa de seguridad)
         return true;
    }

} // class
