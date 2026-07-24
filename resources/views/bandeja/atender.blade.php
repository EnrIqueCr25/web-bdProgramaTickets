@extends('layouts.app')

@section('title', 'Atender Ticket')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-chat-dots"></i> Atender Ticket #{{ $ticket->id_ticket }}</h4>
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
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-pencil-square"></i> Registrar Atención</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('bandeja.guardarAtencion', $ticket->id_ticket) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="descripcion_atencion" class="form-label">
                            Motivo de Atención <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control @error('descripcion_atencion') is-invalid @enderror" 
                                  id="descripcion_atencion" name="descripcion_atencion" 
                                  rows="5" required>{{ old('descripcion_atencion') }}</textarea>
                        @error('descripcion_atencion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="archivo_adjunto" class="form-label">Adjuntar Archivo (Evidencia)</label>
                        <input type="file" class="form-control @error('archivo_adjunto') is-invalid @enderror" 
                               id="archivo_adjunto" name="archivo_adjunto" 
                               accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        <small class="form-text text-muted">
                            Formatos permitidos: PDF, DOC, DOCX, JPG, JPEG, PNG (máx. 10MB)
                        </small>
                        @error('archivo_adjunto')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('bandeja.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Volver
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle"></i> Finalizar Atención
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Información</h5>
            </div>
            <div class="card-body">
                <p><strong>Estado actual:</strong></p>
                @php
                    $estados = [
                        'borrador' => ['badge' => 'secondary', 'text' => 'Borrador'],
                        'enviado' => ['badge' => 'info', 'text' => 'Enviado'],
                        'en_proceso' => ['badge' => 'warning', 'text' => 'En Proceso'],
                        'atendido' => ['badge' => 'primary', 'text' => 'Atendido'],
                        'cerrado' => ['badge' => 'success', 'text' => 'Cerrado'],
                    ];
                    $estado = $estados[$ticket->estado] ?? ['badge' => 'secondary', 'text' => $ticket->estado];
                @endphp
                <span class="badge bg-{{ $estado['badge'] }} badge-estado mb-3">
                    {{ $estado['text'] }}
                </span>

                @if($ticket->atenciones->isNotEmpty())
                    <hr>
                    <p><strong>Atenciones anteriores:</strong></p>
                    @foreach($ticket->atenciones as $atencion)
                        <div class="border-start border-primary border-3 ps-2 mb-2">
                            <small>
                                <strong>{{ $atencion->usuario->nombre ?? $atencion->usuario->name }}</strong><br>
                                {{ \Illuminate\Support\Str::limit($atencion->descripcion_atencion, 50) }}
                            </small>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

