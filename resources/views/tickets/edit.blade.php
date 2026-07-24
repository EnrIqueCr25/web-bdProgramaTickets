@extends('layouts.app')

@section('title', 'Modificar Ticket')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0"><i class="bi bi-pencil"></i> Modificar Ticket #{{ $ticket->id_ticket }}</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('tickets.update', $ticket->id_ticket) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="motivo" class="form-label">Motivo <span class="text-danger">*</span></label>
                        <select class="form-select @error('motivo') is-invalid @enderror" 
                                id="motivo" name="motivo" required>
                            <option value="">Seleccione un motivo</option>
                            @foreach($motivos as $motivo)
                                <option value="{{ $motivo }}" 
                                    {{ old('motivo', $ticket->motivo) == $motivo ? 'selected' : '' }}>
                                    {{ $motivo }}
                                </option>
                            @endforeach
                        </select>
                        @error('motivo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción / Justificación <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                  id="descripcion" name="descripcion" rows="5" required>{{ old('descripcion', $ticket->descripcion) }}</textarea>
                        @error('descripcion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="archivo" class="form-label">Adjuntar Archivo</label>
                        @if($ticket->archivo)
                            <div class="mb-2">
                                <small class="text-muted">Archivo actual: 
                                    <a href="{{ route('tickets.download', $ticket->id_ticket) }}" target="_blank">
                                        <i class="bi bi-file-earmark"></i> Ver archivo actual
                                    </a>
                                </small>
                            </div>
                        @endif
                        <input type="file" class="form-control @error('archivo') is-invalid @enderror" 
                               id="archivo" name="archivo" 
                               accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        <small class="form-text text-muted">
                            Dejar vacío para mantener el archivo actual. Formatos permitidos: PDF, DOC, DOCX, JPG, JPEG, PNG (máx. 10MB)
                        </small>
                        @error('archivo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('tickets.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancelar
                        </a>
                        <div>
                            <button type="submit" name="grabar" class="btn btn-outline-primary">
                                <i class="bi bi-save"></i> Grabar (Borrador)
                            </button>
                            <button type="submit" name="enviar" class="btn btn-primary">
                                <i class="bi bi-send"></i> Enviar
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

