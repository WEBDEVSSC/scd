@extends('adminlte::page')

@section('title', 'Nueva Área')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center mb-2">
        <div>
            <h1 class="m-0 text-dark font-weight-bold">Oficios</h1>
            <small class="text-muted">Registro e incorporación de nuevos oficios institucionales</small>
        </div>
        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary font-weight-bold shadow-sm">
            <i class="fas fa-arrow-left mr-1"></i> Regresar
        </a>
    </div>
@stop

@section('content')

<div class="card card-outline card-purple shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h3 class="card-title font-weight-bold text-dark mb-0">
            <i class="fas fa-folder-plus text-purple mr-2"></i> Formulario de Nuevo Registro
        </h3>
    </div>

    <form action="{{ route('storeOficio') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="card-body p-4">
            <!-- Primera Fila: Datos Principales -->
            <div class="row">
                <!-- Destinatario / Área -->
                <div class="col-md-6 mb-3">
                    <label class="form-label font-weight-bold text-secondary">
                        Destinatario <span class="text-danger">*</span>
                    </label>

                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-light border-right-0">
                                <i class="fas fa-building text-purple"></i>
                            </span>
                        </div>

                        <select name="destinatario_id"
                                class="form-control @error('destinatario_id') is-invalid @enderror"
                                required>
                            <option value="">Seleccione un área...</option>

                            @foreach ($areas as $area)
                                <option value="{{ $area->id }}"
                                    {{ old('destinatario_id') == $area->id ? 'selected' : '' }}>
                                    {{ $area->nombre }} - {{ $area->responsable }}
                                </option>
                            @endforeach
                        </select>

                        @error('destinatario_id')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>      

                <!-- Asunto -->
                <div class="col-md-6 mb-3">
                    <label class="form-label font-weight-bold text-secondary">
                        Asunto <span class="text-danger">*</span>
                    </label>

                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-light border-right-0">
                                <i class="fas fa-file-alt text-purple"></i>
                            </span>
                        </div>

                        <input type="text" 
                               name="asunto" 
                               class="form-control @error('asunto') is-invalid @enderror" 
                               placeholder="Ej. Solicitud de Mantenimiento / Reporte Mensual" 
                               value="{{ old('asunto') }}" 
                               required>

                        @error('asunto')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Segunda Fila: Datos de Contacto y Clasificación (Reservado para campos adicionales) -->

        </div>

        <div class="card-footer bg-light d-flex justify-content-between align-items-center py-3">
            <span class="text-muted small"><span class="text-danger">*</span> Campos obligatorios</span>
            <button type="submit" class="btn btn-purple font-weight-bold px-4 shadow-sm">
                <i class="fas fa-check-circle mr-1"></i> Guardar Registro
            </button> 
        </div>
    </form>
</div>
@stop

@section('footer')
    @include('partials.footer')
@stop

@section('css')
<style>
    /* Estilos de la línea institucional y acentos */
    .text-purple { color: #6f42c1 !important; }

    .card-purple.card-outline {
        border-top: 3px solid #6f42c1;
    }

    /* Botón morado institucional */
    .btn-purple {
        background-color: #6f42c1;
        color: #ffffff;
        border-color: #6f42c1;
        transition: all 0.2s ease;
    }
    .btn-purple:hover {
        background-color: #5a32a3;
        color: #ffffff;
        border-color: #5a32a3;
        transform: translateY(-1px);
    }

    /* Enfoque en controles del formulario */
    .form-control:focus, .custom-select:focus {
        border-color: #6f42c1;
        box-shadow: 0 0 0 0.2rem rgba(111, 66, 193, 0.15);
    }

    /* Ajuste de bordes e íconos en input-groups */
    .input-group-text {
        border-right: none;
    }
    .input-group > .form-control:not(:first-child), 
    .input-group > .custom-select:not(:first-child) {
        border-left: none;
    }
    .input-group:focus-within .input-group-text {
        border-color: #6f42c1;
    }
    
    /* Corrige borde en estado de error de validación */
    .is-invalid ~ .invalid-feedback {
        width: 100%;
    }
</style>
@stop

@section('js')
<script>
    console.log("Formulario de registro cargado correctamente.");
</script>
@stop