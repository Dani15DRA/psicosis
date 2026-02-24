@extends('adminlte::page')
@section('title', 'Mantenimiento Roles')
@section('content')
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 style="color: #333; font-weight: 700;">Roles</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#" style="color: #333;">Mantenimiento</a></li>
                    <li class="breadcrumb-item active" style="color: #333;">Roles</li>
                </ol>
            </div>
        </div>
    </div>
</section>

@include('flash::message')
<section class="content">
    <div class="container-fluid">
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-outline" style="border-top: 3px solid #333;">
                    <div class="card-header">
                        <h3 class="card-title" style="color: #333;">Buscar Roles</h3>
                    </div>
                    <div class="card-body">
                        <form method="GET">
                            <div class="input-group">
                                <input type="text" class="form-control" id="searchText" 
                                    name="searchText" placeholder="Buscar" value="{{$searchText}}" autocomplete="off">
                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-dark" style="background-color: #333; border-color: #333;">
                                        <i class="fa fa-search"></i> Buscar
                                    </button>
                                    <button type="button" class="btn btn-outline-dark" id="btn_limpiar" style="margin-left: 5px;">
                                        <i class="fa fa-times"></i> Limpiar
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>


        <!-- Button to Open Creation Modal -->
    <button type="button" class="btn btn-primary" style="background-color: cornflowerblue ; border-color: cornflowerblue;" data-toggle="modal" data-target="#createModal">
        <i class="fa fa-plus"></i> Nuevo
    </button>
    <br> <br> 

        

        <div class="row">
            <div class="col-lg-12">
                <div class="card card-outline" style="border-top: 3px solid #333;">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tableListado" class="table table-hover" style="width:100%; color: #333;">
                                <thead>
                                    <tr style="background-color: #333; color: white;">
                                    <th>Nombre</th>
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
<div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-labelledby="createModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #333; color: white;">
                <h5 class="modal-title" id="createModalLabel">Nuevo Roles</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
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
                {!! Form::open(['url' => 'mantenimiento/roles', 'method' => 'POST', 'autocomplete' => 'off']) !!}
                {{ Form::token() }}
                
                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label for="name">Descripción:</label>
                        <input type="text" class="form-control" id="name" name="name" maxlength="120" autocomplete="off" required>
                    </div>
                    
                </div>

                <div class="form-row">
            <div class="form-group col-md-12">
                <label for="permissions">Permisos:</label>
                <div id="per_id">
                    @foreach($permisos as $permiso)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="permissions[]" id="permisos_{{ $permiso->id }}" value="{{ $permiso->id }}">
                            <label class="form-check-label" for="permiso_{{ $permiso->id }}">
                                {{ $permiso->name }}
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>



                <!-- Otros Campos del Formulario -->

                <button type="submit" class="btn btn-primary">Guardar</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                {!! Form::close() !!}
            </div>
        </div>
    </div>
</div>

<!-- Modal de Edición -->
<div id="editModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #333; color: white;">
                <h5 class="modal-title">Editar Roles</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editForm">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" id="editRolesId" name="id">

                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <label for="editName">Descripción:</label>
                            <input type="text" class="form-control" id="editName" name="name" maxlength="120" autocomplete="off" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <label for="per_id">Permisos:</label>
                            <div id="per_id">
                            @foreach($permisos as $permiso)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permisos[]" id="permiso_{{ $permiso->id }}" value="{{ $permiso->id }}">
                                    <label class="form-check-label" for="permiso_{{ $permiso->id }}">
                                        {{ $permiso->name }}
                                    </label>
                                </div>
                            @endforeach
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                </form>
            </div>
        </div>
    </div>
</div>







@stop
@section('js')
<script>
    $(document).ready(function() {
        
    $('#createModal').on('hidden.bs.modal', function () {
        $(this).find('form')[0].reset();

    });
        // Mostrar modal si hay errores de validación
        @if ($errors->any())
            $('#createModal').modal('show');
        @endif

        $("#btn_limpiar").on("click", function(event) {
            $("#searchText").val("");
        });

        var userDataTable = $('#tableListado').DataTable({
            processing: true,
            serverSide: true,
            searching: false,
            search: {
                regex: true
            },
            "language": {
                "url": "https://cdn.datatables.net/plug-ins/1.11.3/i18n/es_es.json"
            },
            ajax: {
                url: "{{ url('/') }}/getRoles",
                data: function(d) {
                    d.searchText = $('input[name=searchText]').val();
                }
            },
            columns: [
                { data: 'name', name: 'name' },
                { data: 'Actions', name: 'Actions', orderable: false, searchable: false, sClass: 'text-center' }
            ]
        });

        $('#tableListado').on('click', '.editRoles', function() {
        var id = $(this).data('id');
        $.ajax({
            url: "{{ url('/mantenimiento/roles') }}/" + id + "/edit",
            type: 'GET',
            success: function(response) {
                $('#editRolesId').val(response.rol.id);
                $('#editName').val(response.rol.name);


                // Marcar los permisos del rol
                $.each(response.rolPermisos, function(index, permisoId) {
                    $('#permiso_' + permisoId).prop('checked', true);
                });

                $('#editModal').modal('show');
            }
        });
    });

        $('#editForm').on('submit', function(event) {
            event.preventDefault();
            var id = $('#editRolesId').val();
            $.ajax({
                url: "{{ url('/mantenimiento/roles') }}/" + id,
                type: 'PATCH',
                data: $(this).serialize(),
                success: function(response) {
                    $('#editModal').modal('hide');
                    Swal.fire('Atención', 'Datos actualizados satisfactoriamente!', 'success');
                    userDataTable.ajax.reload();
                },
                error: function(response) {
                    Swal.fire('Error', 'No se pudieron actualizar los datos', 'error');
                }
            });
        });

        $('#createForm').on('submit', function(event) {
            event.preventDefault();
            $.ajax({
                url: "{{ url('/mantenimiento/roles') }}",
                type: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    $('#createModal').modal('hide');
                    Swal.fire('Atención', 'Roles creado con éxito!', 'success');
                    userDataTable.ajax.reload();
                },
                error: function(response) {
                    Swal.fire('Error', 'No se pudo crear el tipo de documento', 'error');
                }
            });
        });

        $('#tableListado').on('click', '.deleteRoles', function() {
            var id = $(this).data('id');
            $('#myModal').modal('show');
            $('#btn_confirm').on('click', function() {
                $.ajax({
                    url: "{{ url('/mantenimiento/roles') }}/" + id,
                    type: 'DELETE',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(response) {
                        $('#myModal').modal('hide');
                        Swal.fire('Atención', 'Roles eliminado con éxito!', 'success');
                        userDataTable.ajax.reload();
                    },
                    error: function(response) {
                        Swal.fire('Error', 'No se pudo eliminar el tipo de documento', 'error');
                    }
                });
            });
        });

        $('div.alert').not('.alert-important').delay(3000).fadeOut(350);
    });
</script>
@stop
