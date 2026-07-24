@extends('layouts.app')

@section('title', 'Mis Tickets')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-list-ul"></i> Mis Tickets</h2>
    <a href="{{ route('tickets.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nuevo Ticket
    </a>
</div>

@if($tickets->isEmpty())
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> No tienes tickets registrados. 
        <a href="{{ route('tickets.create') }}" class="alert-link">Crear un nuevo ticket</a>
    </div>
@else
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Nº Ticket</th>
                            <th>Motivo</th>
                            <th>Usuario Actual</th>
                            <th>Estado</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tickets as $ticket)
                            <tr>
                                <td><strong>#{{ $ticket->id_ticket }}</strong></td>
                                <td>{{ $ticket->motivo }}</td>
                                <td>
                                    @php
                                        $usuarioActual = $ticket->usuarioActual();
                                    @endphp
                                    {{ $usuarioActual ? ($usuarioActual->nombre ?? $usuarioActual->name) . ' ' . ($usuarioActual->apellido ?? '') : 'Sin asignar' }}
                                </td>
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
                                <td>{{ $ticket->fecha_creacion->format('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('tickets.show', $ticket->id_ticket) }}" 
                                           class="btn btn-outline-info" title="Ver Detalle">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if($ticket->puedeModificar())
                                            <a href="{{ route('tickets.edit', $ticket->id_ticket) }}" 
                                               class="btn btn-outline-warning" title="Modificar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endif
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

