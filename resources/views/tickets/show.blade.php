@extends('layouts.app')

@section('title', 'Detalle del Ticket')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="bi bi-ticket-perforated"></i> Ticket #{{ $ticket->id_ticket }}</h4>
                @php
                    $estados = [
                        'borrador' => ['badge' => 'secondary', 'text' => 'Borrador'],
                        'enviado' => ['badge' => 'info', 'text' => 'Enviado'],
                        'en_proceso' => ['badge' => 'warning', 'text' => 'En Proceso'],
                        'atendido' => ['badge' => 'primary', 'text' => 'Atendido'],
                        'cerrado' => ['badge' => 'success', 'text' => 'Cerrado'],
                        'anulado' => ['badge' => 'danger', 'text' => 'Anulado'],
                        'rechazado' => ['badge' => 'danger', 'text' => 'Rechazado'],
                        'aprobado' => ['badge' => 'success', 'text' => 'Aprobado'],
                    ];
                    $estado = $estados[$ticket->estado] ?? ['badge' => 'secondary', 'text' => $ticket->estado];
                @endphp
                <span class="badge bg-{{ $estado['badge'] }} badge-estado">
                    {{ $estado['text'] }}
                </span>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Motivo:</strong>
                    <p>{{ $ticket->motivo }}</p>
                </div>
                <div class="mb-3">
                    <strong>Descripción:</strong>
                    <p class="text-muted">{{ $ticket->descripcion }}</p>
                </div>
                <div class="mb-3">
                    <strong>Creado por:</strong>
                    <p>{{ $ticket->creador->nombre ?? $ticket->creador->name }} {{ $ticket->creador->apellido ?? '' }}</p>
                </div>
                <div class="mb-3">
                    <strong>Fecha de creación:</strong>
                    <p>{{ $ticket->fecha_creacion->format('d/m/Y H:i') }}</p>
                </div>
                @if($ticket->archivo)
                    <div class="mb-3">
                        <strong>Archivo adjunto:</strong>
                        <br>
                        <a href="{{ route('tickets.download', $ticket->id_ticket) }}" 
                           class="btn btn-sm btn-outline-primary" target="_blank">
                            <i class="bi bi-download"></i> Descargar archivo
                        </a>
                    </div>
                @endif
            </div>
        </div>

        @if($ticket->atenciones->isNotEmpty())
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-chat-dots"></i> Atenciones</h5>
                </div>
                <div class="card-body">
                    @foreach($ticket->atenciones as $atencion)
                        <div class="border-start border-primary border-3 ps-3 mb-3">
                            <div class="d-flex justify-content-between">
                                <strong>{{ $atencion->usuario->nombre ?? $atencion->usuario->name }} {{ $atencion->usuario->apellido ?? '' }}</strong>
                                <small class="text-muted">{{ $atencion->fecha_atencion->format('d/m/Y H:i') }}</small>
                            </div>
                            <p class="mt-2">{{ $atencion->descripcion_atencion }}</p>
                            @if($atencion->archivo_adjunto)
                                <a href="{{ route('bandeja.download', $atencion->id_atencion) }}" 
                                   class="btn btn-sm btn-outline-primary" target="_blank">
                                    <i class="bi bi-download"></i> Descargar archivo de atención
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0"><i class="bi bi-diagram-3"></i> Hoja de Ruta</h5>
            </div>
            <div class="card-body">
                @if($ticket->rutas->isEmpty())
                    <p class="text-muted">No hay movimientos registrados.</p>
                @else
                    <div class="timeline">
                        @foreach($ticket->rutas as $ruta)
                            <div class="mb-3 pb-3 border-bottom">
                                <div class="d-flex justify-content-between">
                                    <strong>{{ $ruta->origen->nombre ?? $ruta->origen->name }}</strong>
                                    <small class="text-muted">{{ $ruta->fecha->format('d/m/Y H:i') }}</small>
                                </div>
                                <div class="text-muted">
                                    <i class="bi bi-arrow-right"></i> 
                                    {{ $ruta->destino->nombre ?? $ruta->destino->name }}
                                </div>
                                <div>
                                    <span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $ruta->accion)) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ Auth::user()->esAlumno() ? route('tickets.index') : route('bandeja.index') }}" 
       class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>
@endsection

