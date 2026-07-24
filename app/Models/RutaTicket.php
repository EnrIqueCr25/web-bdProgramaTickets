<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RutaTicket extends Model
{
    protected $table = 'ruta_tickets';
    protected $primaryKey = 'id_ruta';
    public $timestamps = true;

    protected $fillable = [
        'id_ticket',
        'usuario_origen',
        'usuario_destino',
        'accion',
        'fecha',
    ];

    protected $casts = [
        'fecha' => 'datetime',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class, 'id_ticket', 'id_ticket');
    }

    public function origen(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_origen', 'id');
    }

    public function destino(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_destino', 'id');
    }
}
