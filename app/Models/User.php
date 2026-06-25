<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'rol',    
        'estado',
        'idpersona',
        'idperfil'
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

    public function persona()
    {
        return $this->belongsTo(Persona::class, 'idpersona', 'idpersona');
    }

    public function perfil()
    {
        return $this->belongsTo(Perfil::class, 'idperfil', 'idperfil');
    }

    /**
     * Verifica si el usuario tiene un permiso específico.
     * Un Admin tiene acceso total siempre.
     */
    public function tienePermiso($permisoKey)
    {
        if ($this->rol === 'Admin') {
            return true;
        }

        if ($this->perfil && $this->perfil->permisos && $this->perfil->estado) {
            return in_array($permisoKey, $this->perfil->permisos);
        }

        return false;
    }
}
