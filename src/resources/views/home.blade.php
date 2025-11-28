@extends('layouts.app_correo_inicio') 
@section('content')

<script>
	dataLayer.push({'event':'form_registro'});
</script>

<?php
	$tienedatos = \App\Http\Controllers\datosAdicController::tieneDatos() ;
	if ( $tienedatos) {
?>
<!--meta http-equiv="refresh" content="20; URL=/dashboard"-->
<?php
	}
?>
<style>
.panel-default{padding-top:50px;padding-bottom:50px;}
.labelWelcomeTitle{font-size:18px;}
.dvMainOptionsContainer{width:100%;}
.dvLOptionsContainer{width:50%;float:left;font-size:18px;padding-right:25px;text-align:right;}
.dvROptionsContainer{width:50%;float:left;font-size:18px;padding-left:25px;text-align:left;}
.fondo-2{
	{{--
	@if ($tienedatos)
		background:url(../front/images/fondot2.jpg) no-repeat center center fixed;
	@else
		background:url(../front/images/fondoregisterhome3.jpeg) no-repeat center center fixed;
	@endif
	--}}
	background-size:cover;
	min-height:70vh;
	padding-top:50px;
    padding-bottom: 50px;
}
@if ( ! $tienedatos)
	<?php echo $tienedatos; ?>
	#divmsghome{
		/* top:150px; comment by sp2. */
	}
	
	@media screen and   (max-width: 1023px) and (min-width: 200px) {
		#divmsghome {
			top:0px;
		}
	}

}
@endif

.gradient-default{
	background: -moz-linear-gradient(left top, #fff, #c1c1c1c9); 
	background: -webkit-linear-gradient(left top, #fff, #c1c1c1c9); 
	background: linear-gradient(left top, #fff, #c1c1c1c9);
	background-color:transparent;
	background-image:url('/img/fondotranspgradiente.png');
	background-repeat:repeat;
	background-size:auto 480px;
}
</style>
<link rel="stylesheet" href="{{ asset('css/cliente/altaafip.css') }}" type="text/css" media="all" />
<div class="">
    <div class="row">
	<br>
        <div class="col-md-12 " id="divmsghome" style="display:none">                     
			<div class="panel panel-default gradient-default">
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
				
				<!--label class="col-sm-offset-3 col-sm-9 labelWelcomeTitle" -->
				@if ( (isset($mensajeregistro) && $mensajeregistro != '' ) || (! $tienedatos ) )
					<div class="dvMainOptionsContainer" >
						<div class="" style="font-size:20px;text-align:center;margin:20px;background-color:#fff;padding:20px;border-radius:10px;border: 5px solid #e8e8e8; margin:0 auto; width:80%;" >
							¡Bienvenido {{ Auth::user()->name }}!<br>
							Tu cuenta se cre&oacute; con &eacute;xito.<br>
							Ahora pod&eacute;s realizar tus env&iacute;os a cualquier parte del pa&iacute;s, seguirlos y pagarlos, todo online.
							<div style="height:1px;width:100%;background-color:#e8e8e8;margin-top:20px;margin-bottom:20px;" ></div>
							Complet&aacute; los datos y estar&aacute;s listo para operar como:<br><br>
							<button class="btn btn-success" type="button" onclick="window.location.href='{{ url('/datosadic') }}';">Consumidor Final</button> 
							<button class="btn btn-success" type="button" onclick="sp2_modalEmpresa();">Empresa</button>
						</div>
					</div>
				@else
					<div style="text-align: center;font-size: 2.3rem;color: #555;line-height: normal;">
					<p>¡Te damos la bienvenida {{ Auth::user()->name }}!</p>
					<p>Desde aqu&iacute; podr&aacute;s imprimir la etiqueta de env&iacute;o necesaria para despachar tus pedidos</p>
					</div>
					<br>
					<div class="dvMainOptionsContainer" >
						@permission('envios')
						<div class="dvLOptionsContainer" >
							¿Quer&eacute;s crear un nuevo envío?<br/><br/>
							<button class="btn btn-success"  type="button" onclick="window.location.href='ck_envio';" ><img src="{{ url('/img/cajitaenvio.gif') }}" style="width:30px !important">CREAR NUEVO PEDIDO</button>
						</div>
						@endrole
						<div class="dvROptionsContainer" >
							Seguimiento de tus operaciones<br/><br/>
							<button class="btn btn-success" type="button" onclick="	loading('Cargando tu panel...');cargando('/dashboard');" ><i  class="fa fa-btn fa-mail-forward" style="font-size:1.4em;"></i> COMENZAR</button>
						</div>
					</div>
				@endif
                </div>
            </div>
        </div>
    </div>
</div>
<!-- CONTENEDOR DATOS EMPRESA -->
<input type="hidden" id="documentohidden" value="" />
<div style="display:none;" id="contenedorDatosEmpresa" >
	<div class="panel-body" >
		<div class="form-group">
			<label class="col-sm-10 control-label">Nombre completo o Raz&oacute;n social</label>
		</div>
		<div class="form-group">
			<div class="col-sm-6" id="fillRazonSocial"></div>
		</div>
		<div class="row row-div dvsepLarge" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
		<div class="form-group">
			<label class="col-sm-2 control-label">CUIT</label>
			<div class="col-sm-10" id="fillCUIT" ></div>
		</div>
		<div class="row row-div dvsep" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
		<div class="form-group">
			<label class="col-sm-2 control-label">Tel&eacute;fono</label>
			<div class="col-sm-4" id="fillTelefono" ></div>
			<label class="col-sm-3			control-label">Condici&oacute;n impositiva</label>
			<div class="col-sm-3" id="fillCondicionImpositiva" ></div>
		</div>
		<div class="row row-div dvsep" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
		<div class="form-group">
			<label class="col-sm-2 control-label">Domicilio</label>
			<div class="col-sm-10" id="fillDomicilio" ></div>
		</div>
		<div class="row row-div dvsep" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
		<div class="form-group">
			<label class="col-sm-2 control-label">Provincia</label>
			<div class="col-sm-4" id="fillProvincia"></div>
			<label class="col-sm-2 control-label">Localidad</label>
			<div class="col-sm-4" id="fillLocalidad" ></div>
		</div>
		<div class="row row-div dvsep" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
		<div class="form-group">
			<label class="col-sm-2 control-label">Cod. postal</label>
			<div class="col-sm-4" id="fillCP" ></div>
		</div>
		<div class="row row-div dvsep" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>				
		<br/>
		<div class='dv-comment dvafip-comment-warning' id="msgAltaEmpresaWarning" >En caso de continuar como cliente 'NO CATEGORIZADO' complete los datos faltantes.<br>Aseg&uacute;rese de que sean fidedignos.</div>
		<div class='dv-comment dvafip-comment' id="msgAltaEmpresaReqs" ></div>
	</div>
</div>
<div id="dvComboProvincia" style="display:none;" >
	<select class="form-control" name="provincia_afip" id="provincia_afip0" onchange="cambioProvincia();" >
		<option value="" selected="selected">Seleccionar...</option>
		@foreach ($provincias as $provincia)
		<option value="{{ $provincia['codigo'] }}">{{ $provincia['nombre'] }}</option>
		@endforeach
	</select>
</div>
<div id="dvComboLocalidad" style="display:none;" >
	<select class="form-control" id="localidad_afip0" >
		<option value="" selected="selected">Seleccionar...</option>
	</select>
</div>
<!-- END CONTENEDOR DATOS EMPRESA -->
<!-- MODALS GENERICOS -->
  <div class="modal " id="myModalGenerico" role="dialog" data-backdrop="static" >
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title" id="mensajeModalTitleGen" >Mensaje</h4>
        </div>
        <div class="modal-body" id="mensajeModalBodyGen" >
        </div>
        <div class="modal-footer" id="mensajeModalFooterGen" >
		  <button type="button" class="btn btn-default" data-dismiss="modal">Aceptar</button>
        </div>
      </div>
    </div>
  </div> 
  <!-- MODAL LOADING -->
  <div class="modal" id="modalLoading" role="dialog" data-backdrop="static">
    <div class="modal-dialog modal-sm">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="msgLoading" >Cargando...</h4>
        </div>
        <div class="modal-body" id="dvLoading" >
		</div>
      </div>
    </div>
  </div>
  <!-- END LOADING-->


<script>
//20180905GC
var urldashboard = "{{ url('/dashboard') }}";
var url = "{{ url('/') }}";
var eltoken = "<?php echo csrf_token() ?>";
$(document).ready(function(){
		$('#divmsghome').fadeIn();
	}
);
function cargando(url){
	clearTimeout(tiempoFuera);
	irConAjax(url,undefined,'GET');
}		
tiempoFuera = setTimeout(function(){
	@if ($tienedatos)	
			loading3('Cargando tu panel...',undefined,undefined,'blink_text') ;
			cargando('dashboard');	
	@else
			//loading3('Redirigiendo a carga de datos de facturaoión...',undefined,undefined,'blink_text') ;
			//cargando('datosadic');
	@endif
},20000);
</script>
<script src="{{ asset('js/cliente/altaafip.js') }}"></script>
@endsection
