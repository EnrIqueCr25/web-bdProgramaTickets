@extends('layouts.app')

@section('title', 'Panel Administrativo')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-speedometer2"></i> Panel Administrativo</h2>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5>Total Tickets</h5>
                <h2>{{ $estadisticas['total'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-secondary">
            <div class="card-body">
                <h5>Borrador</h5>
                <h2>{{ $estadisticas['borrador'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5>En Proceso</h5>
                <h2>{{ $estadisticas['en_proceso'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5>Cerrados</h5>
                <h2>{{ $estadisticas['cerrado'] }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0"><i class="bi bi-list-ul"></i> Todos los Tickets</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Ticket</th>
                        <th>Alumno</th>
                        <th>Motivo</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tickets as $ticket)
                        <tr>
                            <td><strong>#{{ $ticket->id_ticket }}</strong></td>
                            <td>
                                {{ $ticket->creador->nombre ?? $ticket->creador->name }} 
                                {{ $ticket->creador->apellido ?? '' }}
                            </td>
                            <td>{{ $ticket->motivo }}</td>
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
                                       class="btn btn-outline-info" title="Ver">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if($ticket->estado == 'enviado')
                                        <a href="{{ route('admin.asignar', $ticket->id_ticket) }}" 
                                           class="btn btn-outline-primary" title="Asignar">
                                            <i class="bi bi-person-plus"></i>
                                        </a>
                                    @endif
                                    @if(in_array($ticket->estado, ['atendido', 'en_proceso']))
                                        <button type="button" class="btn btn-outline-success" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalEstado{{ $ticket->id_ticket }}" 
                                                title="Cambiar Estado">
                                            <i class="bi bi-check-circle"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        <!-- Modal para cambiar estado -->
                        <div class="modal fade" id="modalEstado{{ $ticket->id_ticket }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST" action="{{ route('admin.cambiarEstado', $ticket->id_ticket) }}">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title">Cambiar Estado del Ticket #{{ $ticket->id_ticket }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="estado" class="form-label">Nuevo Estado</label>
                                                <select class="form-select" id="estado" name="estado" required>
                                                    <option value="cerrado">Cerrado</option>
                                                    <option value="aprobado">Aprobado</option>
                                                    <option value="rechazado">Rechazado</option>
                                                    <option value="anulado">Anulado</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                            <button type="submit" class="btn btn-primary">Cambiar Estado</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

