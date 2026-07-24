@extends('layouts.app')

@section('title', 'Bandeja de Entrada')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-inbox"></i> Bandeja de Entrada</h2>
</div>

@if($ticketsAsignados->isEmpty())
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> No tienes tickets asignados en este momento.
    </div>
@else
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Ticket</th>
                            <th>Alumno</th>
                            <th>Motivo</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ticketsAsignados as $ticket)
                            <tr>
                                <td><strong>#{{ $ticket->id_ticket }}</strong></td>
                                <td>
                                    {{ $ticket->creador->nombre ?? $ticket->creador->name }} 
                                    {{ $ticket->creador->apellido ?? '' }}
                                </td>
                                <td>{{ $ticket->motivo }}</td>
                                <td>{{ $ticket->fecha_creacion->format('d/m/Y H:i') }}</td>
                                <td>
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
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('tickets.show', $ticket->id_ticket) }}" 
                                           class="btn btn-outline-info" title="Ver Detalle">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('bandeja.atender', $ticket->id_ticket) }}" 
                                           class="btn btn-outline-primary" title="Atender">
                                            <i class="bi bi-chat-dots"></i> Atender
                                        </a>
                                        <a href="{{ route('bandeja.enviar', $ticket->id_ticket) }}" 
                                           class="btn btn-outline-success" title="Enviar">
                                            <i class="bi bi-send"></i> Enviar
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
@endsection

