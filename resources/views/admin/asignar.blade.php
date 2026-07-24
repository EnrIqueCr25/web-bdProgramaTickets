@extends('layouts.app')

@section('title', 'Asignar Ticket')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-person-plus"></i> Asignar Ticket #{{ $ticket->id_ticket }}</h4>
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
                <h5 class="mb-0"><i class="bi bi-send"></i> Asignar a Usuario</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.guardarAsignacion', $ticket->id_ticket) }}">
                    @csrf
                    <div class="mb-3">
                        <label for="usuario_destino" class="form-label">
                            Usuario Destino <span class="text-danger">*</span>
                        </label>
                        <select class="form-select @error('usuario_destino') is-invalid @enderror" 
                                id="usuario_destino" name="usuario_destino" required>
                            <option value="">Seleccione un usuario</option>
                            @foreach($usuarios as $usuario)
                                <option value="{{ $usuario->id }}" {{ old('usuario_destino') == $usuario->id ? 'selected' : '' }}>
                                    {{ $usuario->nombre ?? $usuario->name }} {{ $usuario->apellido ?? '' }} 
                                    ({{ $usuario->rol->nombre ?? 'Sin rol' }})
                                </option>
                            @endforeach
                        </select>
                        @error('usuario_destino')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="accion" class="form-label">
                            Acción <span class="text-danger">*</span>
                        </label>
                        <select class="form-select @error('accion') is-invalid @enderror" 
                                id="accion" name="accion" required>
                            <option value="">Seleccione una acción</option>
                            <option value="atender" {{ old('accion') == 'atender' ? 'selected' : '' }}>Atender</option>
                            <option value="conocimiento" {{ old('accion') == 'conocimiento' ? 'selected' : '' }}>Conocimiento</option>
                            <option value="visto_bueno" {{ old('accion') == 'visto_bueno' ? 'selected' : '' }}>Visto Bueno</option>
                        </select>
                        @error('accion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle"></i> Asignar Ticket
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

