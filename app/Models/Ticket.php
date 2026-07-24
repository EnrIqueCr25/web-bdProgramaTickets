<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    protected $table = 'tickets';
    protected $primaryKey = 'id_ticket';
    public $timestamps = true;

    protected $fillable = [
        'id_usuario_creador',
        'motivo',
        'descripcion',
        'archivo',
        'estado',
        'fecha_creacion',
        'fecha_ultimo_movimiento',
    ];

    protected $casts = [
        'fecha_creacion' => 'datetime',
        'fecha_ultimo_movimiento' => 'datetime',
    ];

    public function creador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_creador', 'id');
    }

    public function rutas(): HasMany
    {
        return $this->hasMany(RutaTicket::class, 'id_ticket', 'id_ticket');
    }

    public function atenciones(): HasMany
    {
        return $this->hasMany(AtencionTicket::class, 'id_ticket', 'id_ticket');
    }

    public function usuarioActual()
    {
        $ultimaRuta = $this->rutas()->orderBy('fecha', 'desc')->first();
        if ($ultimaRuta && $ultimaRuta->destino) {
            return $ultimaRuta->destino;
        }
        return $this->creador;
    }

    public function puedeModificar(): bool
    {
        return $this->estado === 'borrador';
    }
}
