@props(['paciente'])

<form id="formBasico" action="{{ route('pacientes.update', $paciente->codigo) }}" method="POST">
    @csrf
    @method('PUT')
    
    <div class="row">
        <div class="col-md-12">

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="tipo_documento">Tipo Documento</label>
                        <select class="form-control" id="tipo_documento" name="tipo_documento" required>
                            <option value="DNI" {{ $paciente->tipo_documento == 'DNI' ? 'selected' : '' }}>DNI</option>
                            <option value="CEXT" {{ $paciente->tipo_documento == 'CEXT' ? 'selected' : '' }}>Carnet Extranjería</option>
                            <option value="PASA" {{ $paciente->tipo_documento == 'PASA' ? 'selected' : '' }}>Pasaporte</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nro_documento">N° Documento</label>
                        <input type="text" class="form-control" id="nro_documento" name="nro_documento" 
                            value="{{ $paciente->nro_documento }}" required>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="paterno">Apellido Paterno</label>
                        <input type="text" class="form-control" id="paterno" name="paterno" 
                                value="{{ $paciente->paterno }}" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="materno">Apellido Materno</label>
                        <input type="text" class="form-control" id="materno" name="materno" 
                                value="{{ $paciente->materno }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="nombres">Nombres</label>
                        <input type="text" class="form-control" id="nombres" name="nombres" 
                                value="{{ $paciente->nombres }}" required>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="fec_nacimiento">Fecha Nacimiento</label>
                        <input type="date" class="form-control" id="fec_nacimiento" name="fec_nacimiento" 
                                value="{{ $paciente->fec_nacimiento  }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="lug_nacimiento" class="font-weight-bold">Lugar de Nacimiento:</label>
                        <input type="text" maxlength="50" class="form-control" id="lug_nacimiento" name="lug_nacimiento" value="{{ $paciente->lug_nacimiento }}" placeholder="Lugar de Nacimiento">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="sexo">Sexo</label>
                        <select class="form-control" id="sexo" name="sexo" required>
                            <option value="M" {{ $paciente->sexo == 'M' ? 'selected' : '' }}>Masculino</option>
                            <option value="F" {{ $paciente->sexo == 'F' ? 'selected' : '' }}>Femenino</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="raza" class="font-weight-bold">Raza:</label>
                        <select class="form-control" id="raza" name="raza">
                            <option value="">Seleccionar</option>
                            <option value="AFRO-AMERICANO" {{ $paciente->raza == 'AFRO-AMERICANO' ? 'selected' : '' }}>Afro-americano</option>
                            <option value="ASIATICO" {{ $paciente->raza == 'ASIATICO' ? 'selected' : '' }}>Asiatico</option>
                            <option value="CAUCASICO" {{ $paciente->raza == 'CAUCASICO' ? 'selected' : '' }}>Caucasico</option>
                            <option value="MESTIZO" {{ $paciente->raza == 'MESTIZO' ? 'selected' : '' }}>Mestizo</option>
                            <option value="NATIVO" {{ $paciente->raza == 'NATIVO' ? 'selected' : '' }}>Nativo</option>
                            <option value="OTROS" {{ $paciente->raza == 'OTROS' ? 'selected' : '' }}>Otros</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="religion" class="font-weight-bold">Religión:</label>
                        <select class="form-control" id="religion" name="religion">
                            <option value="">Seleccionar</option>
                            <option value="AGNOSTICO" {{ $paciente->religion == 'AGNOSTICO' ? 'selected' : '' }}>Agnostico</option>
                            <option value="BUDISTA" {{ $paciente->religion == 'BUDISTA' ? 'selected' : '' }}>Budista</option>
                            <option value="CATOLICO" {{ $paciente->religion == 'CATOLICO' ? 'selected' : '' }}>Católico</option>
                            <option value="CRISTIANO" {{ $paciente->religion == 'CRISTIANO' ? 'selected' : '' }}>Cristiano</option>
                            <option value="JUDIA" {{ $paciente->religion == 'JUDIA' ? 'selected' : '' }}>Judía</option>
                            <option value="MUSULMAN" {{ $paciente->religion == 'MUSULMAN' ? 'selected' : '' }}>Musulman</option>
                            <option value="NINGUNA" {{ $paciente->religion == 'NINGUNA' ? 'selected' : '' }}>Ninguna</option>
                            <option value="OTROS" {{ $paciente->religion == 'OTROS' ? 'selected' : '' }}>Otros</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="est_civil" class="font-weight-bold">Estado Civil:</label>
                        <select class="form-control" id="est_civil" name="est_civil">
                            <option value="">Seleccionar</option>
                            <option value="SOLTERO" {{ $paciente->est_civil == 'SOLTERO' ? 'selected' : '' }}>Soltero(a)</option>
                            <option value="CASADO" {{ $paciente->est_civil == 'CASADO' ? 'selected' : '' }}>Casado(a)</option>
                            <option value="VIUDO" {{ $paciente->est_civil == 'VIUDO' ? 'selected' : '' }}>Viudo(a)</option>
                            <option value="DIVORCIADO" {{ $paciente->est_civil == 'DIVORCIADO' ? 'selected' : '' }}>Divorciado(a)</option>
                            <option value="CONVIVIENTE" {{ $paciente->est_civil == 'CONVIVIENTE' ? 'selected' : '' }}>Conviviente</option>
                        </select>
                    </div>
                </div>
                
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="correo">Correo Electrónico</label>
                        <input type="email" class="form-control" id="correo" name="correo" 
                                value="{{ strtolower($paciente->correo) }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="celular">Celular</label>
                        <input type="text" class="form-control" id="celular" name="celular" 
                                value="{{ $paciente->celular }}" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="telefono">Teléfono Fijo</label>
                        <input type="text" class="form-control" id="telefono" name="telefono" 
                                value="{{ $paciente->telefono }}">
                    </div>
                </div>
            </div>
         
            
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label for="domicilio">Dirección</label>
                        <input type="text" class="form-control" id="domicilio" name="domicilio" 
                                value="{{ $paciente->domicilio }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="distrito">Distrito</label>
                        <input type="text" class="form-control" id="distrito" name="distrito" 
                                value="{{ $paciente->distrito }}">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="grado_instruccion" class="font-weight-bold">Grado de Instrucción:</label>
                        <select class="form-control" id="grado_instruccion" name="grado_instruccion">
                            <option value="">Seleccionar</option>
                            <option value="ANALFABETO" {{ $paciente->grado_instruccion == 'ANALFABETO' ? 'selected' : '' }}>Analfabeto</option>
                            <option value="PRIMARIA" {{ $paciente->grado_instruccion == 'PRIMARIA' ? 'selected' : '' }}>Primaria</option>
                            <option value="SECUNDARIA" {{ $paciente->grado_instruccion == 'SECUNDARIA' ? 'selected' : '' }}>Secundaria</option>
                            <option value="SUPERIOR TECNICA" {{ $paciente->grado_instruccion == 'SUPERIOR TECNICA' ? 'selected' : '' }}>Superior Técnica</option>
                            <option value="SUPERIOR UNIVERSITARIA" {{ $paciente->grado_instruccion == 'SUPERIOR UNIVERSITARIA' ? 'selected' : '' }}>Superior Universitaria</option>
                        </select>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="ocupacion">Ocupación</label>
                        <input type="text" class="form-control" id="ocupacion" name="ocupacion" 
                                value="{{ $paciente->ocupacion }}">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="centro_laboral">Centro Laboral</label>
                        <input type="text" class="form-control" id="centro_laboral" name="centro_laboral" 
                                value="{{ $paciente->centro_laboral }}">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="responsable">Responsable</label>
                        <input type="text" class="form-control" id="responsable" name="responsable" 
                                value="{{ $paciente->responsable }}">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="terapeuta">Terapeuta Asignado</label>
                        <input type="text" class="form-control" id="terapeuta" name="terapeuta" 
                                value="{{ $paciente->terapeuta }}">
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="informante" class="font-weight-bold">Nombre del Informante:</label>
                        <input type="text" class="form-control" maxlength="50" id="informante" name="informante" value="{{ $paciente->informante }}" placeholder="Nombre del Informante">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="fuente" class="font-weight-bold">Fuente de Referencia 1:</label>
                        <input type="text" class="form-control" maxlength="50" id="fuente" name="fuente" value="{{ $paciente->fuente }}" placeholder="Referencia 1">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="fuente2" class="font-weight-bold">Costo:</label>
                        <input type="text" class="form-control" maxlength="50" id="fuente2" name="fuente2" value="{{ $paciente->fuente2 }}" placeholder="Costo del Tratamiento">
                    </div>
                </div>

            </div>

            <div class="row">
                <div class="col-md-12 text-right mt-3">
                    <button type="button" class="btn btn-primary" id="btnGuardarBasico">
                        <i class="fas fa-save mr-1"></i>Guardar Cambios
                    </button>
                </div>
            </div>
        </div>

    </div>
</form>
