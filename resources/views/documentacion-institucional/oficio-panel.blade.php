@extends('adminlte::page')

@section('title', 'Oficios | Dashboard')

@section('plugins.Sweetalert2', true)

@section('plugins.Datatables', true)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center mb-2">
        <div>
            <h1 class="m-0 text-dark font-weight-bold">Gestión y administración de oficios institucionales</h1>
            <small class="text-muted">Este formato es de uso exclusivo para emisión y envío externo.</small>
        </div>
        <a href="{{ route('createOficio') }}" class="btn btn-purple shadow-sm font-weight-bold px-3">
            <i class="fas fa-plus mr-1"></i> NUEVO REGISTRO
        </a>
    </div>
@stop

@section('content')

<!-- Alertas SweetAlert2 -->
@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            title: '¡Registro completado!',
            text: "{{ session('success') }}",
            icon: 'success',
            confirmButtonColor: '#6f42c1',
            confirmButtonText: 'Aceptar'
        });
    });
</script>
@endif

@if(session('delete'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            title: '¡Datos eliminados exitosamente!', 
            icon: 'success',
            confirmButtonColor: '#6f42c1',
            confirmButtonText: 'Aceptar'
        });
    });
</script>
@endif

<div class="card card-outline card-purple shadow-sm border-0">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table id="areaTable" class="table table-hover align-middle w-100">
                <thead class="bg-light text-secondary">
                    <tr>
                        <th class="text-center" style="width: 5%">ID</th>
                        <th>Cons.</th>
                        <th >Emisor</th>
                        <th>Destinatario</th>
                        <th>Asunto</th>
                        <th>Documento</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($oficios as $oficio)
                    <tr>
                        <td class="text-center align-middle font-weight-bold text-muted">{{ $oficio->id }}</td>
                        <td class="align-middle">
                            <span class="badge badge-light border px-2 py-1 text-purple font-weight-bold">
                            
                                {{ $oficio->area->siglas }}/{{ str_pad($oficio->consecutivo, 3, '0', STR_PAD_LEFT) }}/{{ $oficio->created_at->format('Y') }}
                            </span>
                        </td>
                        <td class="align-middle">
                            <div class="font-weight-bold text-dark">
                                {{ $oficio->emisor->nombre }}
                            </div>
                            <div class="small text-secondary mt-1">
                                <span class="font-weight-bold">Responsable:</span>
                                {{ $oficio->emisor->responsable }}
                            </div>
                        </td>
                        <td class="align-middle">
                            <div class="font-weight-bold text-dark">
                                {{ $oficio->destinatario->nombre }}
                            </div>
                            <div class="small text-secondary mt-1">
                                <span class="font-weight-bold">Responsable:</span>
                                {{ $oficio->destinatario->responsable }}
                            </div>
                        </td>

                        <td class="text-center align-middle">
                            <span class="badge badge-light border text-monospace text-secondary px-2 py-1">{{ $oficio->asunto }}</span>
                        </td>

                        <td class="text-center align-middle">
                            @if($oficio->documento)
                                <span class="badge badge-success px-2 py-1" data-toggle="tooltip" title="{{ $oficio->documento }}">
                                    <i class="fas fa-file-alt mr-1"></i> Adjunto
                                </span>
                            @else
                                <span class="badge badge-danger px-2 py-1" data-toggle="tooltip" title="Sin documento">
                                    <i class="fas fa-file-excel mr-1"></i> Sin archivo
                                </span>
                            @endif
                        </td>
                        
                        <td class="text-center align-middle">
                            <a href="{{ route('showArea', $oficio->id) }}" class="btn btn-sm btn-light text-purple border" data-toggle="tooltip" title="Configurar área">
                                <i class="fas fa-cog"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@stop

@section('footer')
    @include('partials.footer')
@stop

@section('css')
<style>
    /* Estilos Generales para la Identidad Morada */
    .text-purple { color: #6f42c1 !important; }
    
    .link-purple {
        color: #6f42c1;
        transition: color 0.2s;
    }
    .link-purple:hover {
        color: #5a32a3;
        text-decoration: underline;
    }

    /* Botón Principal Morado */
    .btn-purple {
        background-color: #6f42c1;
        color: #ffffff;
        border-color: #6f42c1;
    }
    .btn-purple:hover {
        background-color: #5a32a3;
        color: #ffffff;
        border-color: #5a32a3;
    }

    /* Borde Superior de la Tarjeta */
    .card-purple.card-outline {
        border-top: 3px solid #6f42c1;
    }

    /* Badges Suaves */
    .badge-soft-purple { background-color: #f3e8ff; color: #6f42c1; font-weight: 700; }
    .badge-soft-secondary { background-color: #f1f5f9; color: #475569; font-weight: 600; }
    .badge-soft-success { background-color: #dcfce7; color: #166534; font-weight: 600; }
    .badge-soft-info { background-color: #e0f2fe; color: #075985; font-weight: 600; }
    .badge-soft-dark { background-color: #f3f4f6; color: #1f2937; font-weight: 600; }
    .badge-soft-warning { background-color: #fef3c7; color: #92400e; font-weight: 600; }
    .badge-soft-danger { background-color: #fee2e2; color: #991b1b; font-weight: 600; }

    /* Ajustes generales de la Tabla */
    #areaTable thead th {
        border-bottom: 2px solid #e2e8f0;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    #areaTable tbody td {
        vertical-align: middle !important;
        font-size: 0.92rem;
    }
    .table-hover tbody tr:hover {
        background-color: #faf5ff; /* Resaltado sutil en morado claro al pasar el mouse */
    }

    /* Paginación de DataTables en Morado */
    .page-item.active .page-link {
        background-color: #6f42c1 !important;
        border-color: #6f42c1 !important;
    }
    .page-link {
        color: #6f42c1;
    }
    .page-link:hover {
        color: #5a32a3;
    }
</style>
@stop

@section('js')
<script>
    $(document).ready(function() {
        $('[data-toggle="tooltip"]').tooltip();

        $('#areaTable').DataTable({
            "responsive": true,
            "autoWidth": false,
            "language": {
                "sProcessing":     "Procesando...",
                "sLengthMenu":     "Mostrar _MENU_ registros",
                "sZeroRecords":    "No se encontraron resultados",
                "sEmptyTable":     "Ningún dato disponible en esta tabla",
                "sInfo":           "Mostrando _START_ al _END_ de _TOTAL_ registros",
                "sInfoEmpty":      "Mostrando 0 al 0 de 0 registros",
                "sInfoFiltered":   "(filtrado de _MAX_ registros)",
                "sSearch":         "Buscar:",
                "sLoadingRecords": "Cargando...",
                "oPaginate": {
                    "sFirst":    "Primero",
                    "sLast":     "Último",
                    "sNext":     "Siguiente",
                    "sPrevious": "Anterior"
                }
            }
        });
    });
</script>
@stop