<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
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
        'nombre',
        'apellido',
        'correo',
        'rol_id',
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

    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'rol_id', 'id_rol');
    }

    public function ticketsCreados(): HasMany
    {
        return $this->hasMany(Ticket::class, 'id_usuario_creador', 'id');
    }

    public function rutasOrigen(): HasMany
    {
        return $this->hasMany(RutaTicket::class, 'usuario_origen', 'id');
    }

    public function rutasDestino(): HasMany
    {
        return $this->hasMany(RutaTicket::class, 'usuario_destino', 'id');
    }

    public function atenciones(): HasMany
    {
        return $this->hasMany(AtencionTicket::class, 'usuario_atendio', 'id');
    }

    public function esAlumno(): bool
    {
        return $this->rol && $this->rol->nombre === 'Alumno';
    }

    public function esTrabajador(): bool
    {
        return $this->rol && $this->rol->nombre === 'Trabajador';
    }

    public function esAdministrador(): bool
    {
        return $this->rol && $this->rol->nombre === 'Administrador';
    }
}
