@extends('adminlte::page')
@section('title', 'Mantenimiento Categoría Laboratorio')
@section('css')
<link href="{{ asset('css/form.css') }}" rel="stylesheet">
<link href="{{ asset('css/main.css') }}" rel="stylesheet">

@endsection

@section('content')
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1><i class="fas fa-users-cog mr-2"></i>Mantenimiento de Categoría Laboratorio</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#"><i class="fas fa-home mr-1"></i>Inicio</a></li>
                    <li class="breadcrumb-item"><a href="#"><i class="fas fa-cogs mr-1"></i>Mantenimiento</a></li>
                    <li class="breadcrumb-item active"><i class="fas fa-user-shield mr-1"></i>Categoría</li>
                </ol>
            </div>
        </div>
    </div>
</section>

@include('flash::message')

<section class="content">
    <div class="container-fluid">
        <!-- Mensajes Flash -->
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif
        
        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-triangle mr-2"></i>Por favor corrige los siguientes errores:
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif

        <div class="row">
            <div class="col-md-12">
                <div class="card card-outline card-primary">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title"><i class="fas fa-search mr-2"></i>Buscar Categoría</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="GET" class="form-inline">
                            <div class="input-group w-100">
                                <input type="text" class="form-control" id="searchText" 
                                    name="searchText" placeholder="Buscar por descripción" 
                                    value="{{$searchText}}" autocomplete="off">
                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-search mr-1"></i> Buscar
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary ml-2" id="btn_limpiar">
                                        <i class="fa fa-eraser mr-1"></i> Limpiar
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-12">
                <button type="button" class="btn btn-primary btn-shadow" data-toggle="modal" data-target="#createModal">
                    <i class="fas fa-user-plus mr-2"></i>Nueva Categoría
                </button>
            </div>
        </div>

        
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tableListado" class="table table-hover" style="width:100%;">
                                <thead>
                                    <tr>
                                        <th>Descripción</th>
                                        <th>Fecha</th>
                                        <th width="120" class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Aquí se llenarán los datos de la tabla -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!--eliminar-->
<div id="myModal" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #333; color: white;">
                <h4 class="modal-title"><i class="fa fa-exclamation-triangle"></i> Advertencia</h4>
                <button type="button" class="close" data-dismiss="modal" style="color: white;">&times;</button>
            </div>
            <div class="modal-body" style="color: #333;">
                <p>¿Desea anular el registro seleccionado?</p>
            </div>
            <div class="modal-footer">
                <button type="button" id="btn_confirm" class="btn btn-dark btn-round" data-dismiss="modal" style="background-color: #333; border-color: #333;">
                    <i class="fa fa-check"></i> Continuar
                </button>
                <button type="button" id="btn_cancel" class="btn btn-outline-dark btn-round" data-dismiss="modal">
                    <i class="fa fa-times"></i> Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Create Modal -->
<div class="modal fade" id="createModal" style="overflow:hidden;"  role="dialog" aria-labelledby="createModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #333; color: white;">
                <h5 class="modal-title" id="createModalLabel">Nueva Categoría</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="max-height: 80vh; overflow-y: auto;">
                <!-- Mensajes Flash -->
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Formulario de Creación -->
                {!! Form::open(['url' => 'mantenimiento/categoria', 'method' => 'POST', 'autocomplete' => 'off']) !!}
                {{ Form::token() }}
                
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="txtDescripcion">Descripción:</label>
                        <input type="text" class="form-control" id="txtDescripcion" name="txtDescripcion" maxlength="100" autocomplete="off" required>
                    </div>
                </div>


                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-2"></i>Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-2"></i>Guardar
                    </button>
                </div>
                {!! Form::close() !!}
            </div>
        </div>
    </div>
</div>

<!-- Modal de Edición -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="editModalLabel"><i class="fas fa-user-edit mr-2"></i>Editar Categoría</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="max-height: 80vh; overflow-y: auto;">
                <form id="editForm" method="POST" autocomplete="off">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" id="editCategoriaId" name="idCategoria">
                    
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="editDescripcion">Descripción:</label>
                            <input type="text" class="form-control" id="editDescripcion" name="txtDescripcion" maxlength="100" autocomplete="off" required>
                        </div>
                    </div>
                 
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times mr-2"></i>Cancelar
                        </button>
                        <button type="submit" class="btn btn-info">
                            <i class="fas fa-save mr-2"></i>Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>





@stop
@section('js')
<script src="{{ asset('vendor/select2/js/select2.min.js') }}"></script>

<script>

    $(document).ready(function() {
        
    $('#createModal').on('hidden.bs.modal', function () {
        $(this).find('form')[0].reset();

    });
        $('.js-example-basic-single').select2({
            width: 'resolve'
        });
    });

     $(document).ready(function() {
        // Mostrar modal si hay errores de validación
        @if ($errors->any())
            $('#createModal').modal('show');
        @endif
    });
    $(document).ready(function() {
        $("#btn_limpiar").on("click", function(event) {
            $("#searchText").val("");
        });
    });

    $(function () {
        var userDataTable = $('#tableListado').DataTable({
            processing  : true,
            serverSide  : true,
            searching   : false,
            search: {
                regex: true
            },
            "language": {
                "url": "https://cdn.datatables.net/plug-ins/1.11.3/i18n/es_es.json"
            },
            ajax: {
                    url: "{{ url('/') }}/getCategoria",
                        data: function (d) {
                        d.searchText = $('input[name=searchText]').val();
                    }
                },
            columns: [
                {data: 'cat_descripcion', name: 'cat_descripcion'},
                {data: 'cat_fecha', name: 'cat_fecha'},
                {data: 'Actions', name: 'Actions', orderable:false, serachable:false, sClass:'text-center'},
            ]
        });


            // Editar Categoría
            $('#tableListado').on('click', '.editCategoria', function() {
                var id = $(this).data('id');
                $.ajax({
                    url: "{{ url('/mantenimiento/categoria') }}/" + id + "/edit",
                    type: 'GET',
                    success: function(response) {
                        $('#editCategoriaId').val(response.cat.cat_cod);
                        $('#editDescripcion').val(response.cat.cat_descripcion);
                        $('#editModal').modal('show');
                    }
                });
            });

            $('#editForm').on('submit', function(event) {
                event.preventDefault();
                var id = $('#editCategoriaId').val();
                $.ajax({
                    url: "{{ url('/mantenimiento/categoria') }}/" + id,
                    type: 'PATCH',
                    data: $(this).serialize(),
                    success: function(response) {
                        $('#editModal').modal('hide');
                        Swal.fire('Atención', 'Datos actualizados satisfactoriamente!', 'success');
                        userDataTable.ajax.reload();
                    },
                });
            });



        $('#tableListado').on('click', '.deleteCategoria', function() {
            var id = $(this).data('id');
            $('#myModal').modal('show');
            $('#btn_confirm').on('click', function() {
                $.ajax({
                    url: "{{ url('/mantenimiento/categoria') }}/" + id,
                    type: 'DELETE',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(response) {
                        $('#myModal').modal('hide');
                        Swal.fire('Atención', 'Categoría eliminada con éxito!', 'success');
                        userDataTable.ajax.reload();
                    },
                    error: function(response) {
                        Swal.fire('Error', 'No se pudo eliminar al categoría', 'error');
                    }
                });
            });
        });

    });

    $('div.alert').not('.alert-important').delay(3000).fadeOut(350);
</script>
@stop

