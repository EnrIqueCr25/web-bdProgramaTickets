<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AtencionTicket extends Model
{
    protected $table = 'atencion_tickets';
    protected $primaryKey = 'id_atencion';
    public $timestamps = true;

    protected $fillable = [
        'id_ticket',
        'usuario_atendio',
        'descripcion_atencion',
        'archivo_adjunto',
        'fecha_atencion',
    ];

    protected $casts = [
        'fecha_atencion' => 'datetime',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class, 'id_ticket', 'id_ticket');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_atendio', 'id');
    }
}
