@extends('mcr.menu_completo')
@section('contenido_pagina')
	<div class="container-fluid bg-correo-2 p-5">
		<div class="row justify-content-center ">
			<div class="col-xs-12">
				<div>
	                <h4 class="fw-semibold">Promociones</h4>
	            </div>
				Ingresá los datos solicitados. Se entiende por Promociones toda aquella documentación que figura en la página de términos y condiciones.
			</div>	
		</div>

		

		<div class="container mt-2 mb-5 content-container">
	        <div class="card">
	            <div class="card-header fs-5 fw-semibold" style="background-color: #eeeeee;">
	                Datos de la Promoción
	            </div>
	            <div class="card-body text-center p-2 p-md-5">
	                <div class="row">
	                    <div class="px-2 px-md-5">
	                        <div class="px-2 px-md-5">
	                            <div class="row">
	                            	<form id="form-promocion" action="{{ url('admin/promociones') }}" role="form" method="POST">
	                                    {{ csrf_field() }}

	                                    {{-- es necesario para la grilla, se quita cuando ésta se cambie de lugar --}}
										<input type="hidden" id="flagF5" name="flagF5" value="{{ $flagF5 }}">

	                                    <div class="row mb-2">
	                                        <div class="col-12">
	                                            <div class="form-group form-floating">
	                                                <input type="text" id="titulo" name="titulo" maxlength="191" class="form-control" placeholder="Título" value="{{ old('titulo') }}" data-checkfield="true">
	                                                <label for="titulo">Título</label>
	                                            </div>
	                                        </div>
	                                    </div>
	                                    <div class="row mb-2">
	                                        <div class="col-12">
	                                            <div class="form-group form-floating">
	                                                <input type="text" id="archivo" name="archivo" maxlength="191" class="form-control" placeholder="Nombre Archivo" value="{{ old('archivo') }}" data-checkfield="true">
	                                                <label for="archivo">Nombre Archivo</label>
	                                            </div>
	                                        </div>
	                                    </div>
	                                    <div class="row mb-2">
	                                        <div class="col-12">
	                                            <div class="form-group form-floating">
	                                                <input type="date" id="desde" name="desde" class="form-control" placeholder="Fecha desde" value="{{ old('desde') }}" data-checkfield="true">
	                                                <label for="desde">Fecha desde</label>
	                                            </div>
	                                        </div>
	                                    </div>
	                                    <div class="row mb-2">
	                                        <div class="col-12">
	                                            <div class="form-group form-floating">
	                                                <input type="date" id="hasta" name="hasta" class="form-control" placeholder="Fecha hasta" value="{{ old('hasta') }}" data-checkfield="true">
	                                                <label for="hasta">Fecha hasta</label>
	                                            </div>
	                                        </div>
	                                    </div>
	                                    <div class="row mb-2">
	                                        <div class="col-12">
	                                            <div class="form-group form-floating">
	                                                <select class="form-select" name="habilitado" id="habilitado"
	                                                        data-checkfield="true">
	                                                    <option value="" selected="selected">Seleccione ...</option>
	                                                    <option value="1">Si</option>
	                                                    <option value="0">No</option>
	                                                </select>
	                                                <label for="habilitado">Habilitado</label>
	                                            </div>
	                                        </div>
	                                    </div>
	                                    <div class="row mb-2 text-start">
	                                        <div class="col-12">
	                                            <div id="div-promocion-errors" class="d-none">
	                                                <small id="small-promocion-errors" class="text-danger fw-semibold"></small>
	                                            </div>
	                                        </div>
	                                    </div>
	                                    <div class="row mb-2">
	                                        <div class="col-12 row justify-content-center pt-4">
	                                            <div class="col-12 col-md-6 text-center ">
	                                                <button id="btn-save-promocion" type="button" class="btn btn-correo-primary">
	                                                    Guardar Promoción
	                                                </button>
	                                            </div>
	                                        </div>
	                                    </div>
	                                </form>
	                            </div>
	                        </div>
	                    </div>
	                </div>
	            </div>
	        </div>
	    </div>

	    @include('common.errors')
	    @include('common.success')
	    @include('common.warning')

	    <div class="mt-4">
	        <ul class="nav nav-tabs my-3" id="list_tabs" role="tablist">
	            <li class="nav-item col-xs-3" id="li_pendientes" role="presentation">
	                <button class="nav-link active" data-bs-toggle="tab" href="#listado"
	                        id="listado" role="tab" aria-selected="true">
	                    Promociones
	                </button>
	            </li>
	        </ul>
	    </div>
	    <div class="row mb-2 text-start">
            <div class="col-12">
                <div id="div-promocion-errors" >
                    <small id="small-grilla-errors" class="text-danger fw-semibold"></small>
                </div>
            </div>
        </div>
	    @include('configuraciones.promociones.list')
	</div>

	<?php echo $modals; ?>
	@include('mcr.footer2')
@endsection

@section('js')
	<script type="text/javascript" src="{{ asset('js/jquery.mask.js') }}"></script>

	<script>
	var eltoken = "{{ csrf_token() }}";
	var laurl = "{{ url('/') }}";

    $( "#btn-save-promocion" ).on( "click", function() {
		$("#small-promocion-errors").html(' ');
		var error = false;

		if ( validateRequired('#titulo') ){
	    	$('#div-promocion-errors').removeClass('d-none');
	    	$("#small-promocion-errors").append("<br>* Título.");
	    	error = true;
		}

		if ( validateRequired('#archivo') ){
	    	$('#div-promocion-errors').removeClass('d-none');
	    	$("#small-promocion-errors").append("<br>* Nombre Archivo.");
	    	error = true;
		}

		if ( validateRequired('#desde') ){
	    	$('#div-promocion-errors').removeClass('d-none');
	    	$("#small-promocion-errors").append("<br>* Fecha desde.");
	    	error = true;
		}

	    if ( validateRequired('#hasta') ){
	    	$('#div-promocion-errors').removeClass('d-none');
	    	$("#small-promocion-errors").append("<br>* Fecha hasta.");
	    	error = true;
		}

		if ( validateRequired('#habilitado') ){
	    	$('#div-promocion-errors').removeClass('d-none');
	    	$("#small-promocion-errors").append("<br>* Habilitado.");
	    	error = true;
		}

		if(error == false) {
			$('#div-promocion-errors').addClass('d-none');
			$('#form-promocion').submit();
		}
	});

	const validateRequired = (obj) => {
	    if ( $(obj).val() == '') {
	        $(obj).addClass('border border-danger');
	        return true;
	    }
	    $(obj).removeClass('border border-danger');
	    return false;
	}
	</script>
@endsection
