@extends('layouts.app')
@section('content')
<link rel="stylesheet" href="{{ asset('css/register.css') }}" >
<script type="text/javascript" src="{{ asset('js/jquery.mask.js') }}"></script>
<script src="{{ asset('js/register.js') }}"></script>
<div class="fondo-welcome">
<br><br>
<div class="container" >
    <div class="col-md-10 col-md-offset-1">
        <div class="">
            <div class="panel panel-default">
                <div class="panel-heading">Registro de usuario <!-- <?php echo date('Y-m-d H:i:s'); /* add date kb-142 */ ?> --></div>
                <div class="panel-body">	
					@if (session('status'))
						<div class="alert alert-success">
							{{ session('status') }}
						</div>
					@endif
					@if (session('warning'))
						<div class="alert alert-warning">
							{{ session('warning') }}
						</div>
					@endif
					@if ( isset($mensajeerror) )
						<div class="alert alert-warning">
							{{ $mensajeerror }}
						</div>
					@endif
					
					<?php if($register_disabled) { /* add if kb-142 */ ?>
						Te pedimos disculpas, en este momento estamos realizando mejoras en el sitio. Esto puede demorar, por favor volv&eacute; a intentarlo m&aacute;s tarde.
					<?php } else { ?>
                    <form class="form-horizontal" role="form" method="POST" action="{{ route('register') }}" onsubmit="return ValidaRegistro();" >
                        {{ csrf_field() }}
                        <div class="form-group{{ $errors->has('name') ? ' has-error' : '' }}">
                            <label for="name" class="col-md-4 control-label">Nombre</label>
                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control" name="name" value="{{ old('name') }}" maxlength="30" required autofocus tabindex=1>
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group{{ $errors->has('lastname') ? ' has-error' : '' }}">
                            <label for="name" class="col-md-4 control-label">Apellido</label>
                            <div class="col-md-6">
                                <input id="apellido" type="text" class="form-control" name="lastname" value="{{ old('lastname') }}" maxlength="30" required autofocus tabindex=2>
                                @if ($errors->has('lastname'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('lastname') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                            <label for="email" class="col-md-4 control-label">Correo electr&oacute;nico</label>
                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" maxlength="190" required tabindex=3>
                                @if ($errors->has('email'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group{{ $errors->has('celular') ? ' has-error' : '' }}">
                            <label for="celular" class="col-md-4 control-label">Cod. Area</label>
							<div class="col-sm-2">
								<input title="" name="codigo_area_celular" id="codigo_area_celular" class="form-control ayudita" pattern="[0-9]{1,6}$" data-original-title="Código de área del teléfono de la empresa o persona" type="text" maxlength="4" required tabindex=4>
							</div>							
							<label for="celular" class="col-md-1 control-label" style="padding-left:0px;">Tel&eacute;fono</label>
							<div class="col-sm-3">
								<input title="" name="celular" id="celular" class="form-control ayudita" pattern="[0-9]{1,10}$" data-original-title="Sólo el número de teléfono de la empresa o persona" type="text" maxlength="10" required tabindex=5>
                                @if ($errors->has('celular'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('celular') }}</strong>
                                    </span>
                                @endif							
							</div>
                        </div>
                        <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
                            <label for="password" class="col-md-4 control-label">Contrase&ntilde;a</label>
                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control" name="password" maxlength="20" required tabindex=6 />
                                @if ($errors->has('password'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="password-confirm" class="col-md-4 control-label">Confirmar Contrase&ntilde;a</label>
                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" maxlength="20" required tabindex=7 />
                            </div>
                        </div>						
						<div class="form-group como-llegaste">
                            <label for="name" class="col-md-4 control-label">Donde conociste MiCorreo?</label>
                            <div class="col-md-6">
                                <select name="donde_nos_conociste" class="form-control donde-nos-conociste" required >
								<option value="">Seleccionar...</option>								
								@foreach ($encuestaDonde as $encuesta)
									<option value="{{ $encuesta->id }}"> {{ $encuesta->descripcion }}</option>
								@endforeach	
									
								</select>
								 
                            </div>
						</div>		
						<div class="form-group group-ejecutivo-comercial d-none" >
							<label for="name" class="col-md-4 control-label">Nro de Ejecutivo</label>
							<div class="col-md-6">
								<input id="ejecutivo-comercial" type="ejecutivo-comercial" class="form-control ejecutivo-comercial" name="ejecutivo_comercial" maxlength="10"  />
							</div>
                        </div>
								
						<div class="form-group">
							<label ayuda="Tildá 'NO SOY ROBOT' para comprobar que sos humano..."  class="col-md-4 control-label">¿sos humano?</label>
							<div class="col-md-6 ">					
								{!! ReCaptcha::htmlFormSnippet() !!}
							</div>
						</div>
						
                        <div id="dvTerms" class="form-group">
                            <label for="password-confirm" class="col-md-4 control-label">Acepto t&eacute;rminos y condiciones</label>
                            <div class="col-md-6">
                                <input type="checkbox" onclick="chkTerms(this);" class="clsterminosycondiciones" id="terminosycondiciones" name="terminosycondiciones" value=""  tabindex=9 />
                                <label for="terminosycondiciones"></label>
								<a href="{{ route('terminosycondiciones') }}" target="_blank" >
									<img class="clsterminosycondicionesimg" id="terminosycondicionesimg"  style="width:25px;height:25px;"   src="{{ asset('img/termsandcond25x25.png') }}" />
								</a>
								<span id="spTerms" class="help-block" style= "display:none;" >
									<strong>Debe aceptar los t&eacute;rminos y condiciones</strong>
								</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-10" style="text-align:right;">
                                <button type="submit" class="btn btn-primary" tabindex=10>
                                    Registrate
                                </button>
                            </div>
                        </div>
                    </form>
					<?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<script>
jQuery(document).ready(function(){
	
	$(".group-ejecutivo-comercial").hide();
	
	var nombre = "<?php if (isset($nombre)) echo str_replace("'","",str_replace('"',"",$nombre)); ?>";
	var apellido = "<?php if (isset($apellido)) echo str_replace("'","",str_replace('"',"",$apellido)); ?>";
	var email = "<?php if (isset($email)) echo str_replace("'","",str_replace('"',"",$email)); ?>";
	var codigo_area_celular = "<?php if (isset($codigo_area_celular)) echo str_replace("'","",str_replace('"',"",$codigo_area_celular)); ?>";
	var celular = "<?php if (isset($celular)) echo str_replace("'","",str_replace('"',"",$celular)); ?>";	
	var nombre2 = "<?php if ( (isset($request->name)) && ($request->name != "") ) echo str_replace("'","",str_replace('"',"",$request->name)); ?>";
	if (nombre2 != "") nombre = nombre2;
		

	$("#name").val(nombre);
	$("#apellido").val(apellido);
	$("#email").val(email);
	$("#codigo_area_celular").val(codigo_area_celular);
	$("#celular").val(celular);	

	$( ".donde-nos-conociste" ).change(function() {
			if($(this).val() == 6 ){
				$(".group-ejecutivo-comercial").show();
				$('.ejecutivo-comercial').prop('required',true);
			}else{
				$(".group-ejecutivo-comercial").hide();
				$('.ejecutivo-comercial').prop('required',false);
			}			
			
			
	});
	
	
});
</script>
@endsection
