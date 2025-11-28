@extends('layouts.app_correo')
@section('content')
<link rel="stylesheet" href="{{ asset('css/cliente/datosadic.css') }}?r={{ config('version.v') }}" type="text/css" media="all" />
<script src="{{ asset('js/datelang_bootstrap.js') }}"></script>
<?php
	$nombre = "";
	$apellido = "";
	$telefono = "";
	$email = "";
	$condicion_impositiva = "";
	$documento = "";
	$tipo_documento = "";
	$obs_agente = "";
	$calle = "";
	$altura = "";
	$piso = "";
	$departamento = "";
	$provincia = "";
	$localidad = "";
	$cp = "";
	$usuario = DB::table('users')->where('id', '=', Auth::id())->get();
	$nombre = (isset($usuario[0]->name))?$usuario[0]->name:"";
	$apellido = (isset($usuario[0]->lastname))?$usuario[0]->lastname:"";
	$email = (isset($usuario[0]->email))?$usuario[0]->email:"";
	$telefono = (isset($usuario[0]->celular))?$usuario[0]->celular:"";
		
	$EXENTOPERCEPCION = "";
	$TASAEXENCION = "";
	$FECHADESDEEXENTO = "";
	$FECHAHASTAEXENTO = "";
	$NROCERTIFICADOEXENCION = "";
	
	$claseReq = "hNoReq";
	$redirectenvio = "0";

	
	$nombre_datos = "";
	$apellido_datos = "";
	$email_datos = "";

	$datos = DB::table('DATOS_ADICIONALES')->where('USU_ID', '=', Auth::id())->get();
	$mismosdatos = "0";
	$tienedatos = "0";
	if (COUNT($datos)>0){
		$tienedatos = "1";
		$telefono = (isset($datos[0]->TELEFONO))?$datos[0]->TELEFONO:"";
		$condicion_impositiva = (isset($datos[0]->CONDICION_IMPOSITIVA))?$datos[0]->CONDICION_IMPOSITIVA:"";
		if ($condicion_impositiva != ""){
			$datoCI = DB::table('CONDICION_IMPOSITIVA')->where('id', '=', $condicion_impositiva)->get();
			$condicion_impositiva = $datoCI[0]->CODIGO;
		}
		$documento = (isset($datos[0]->DOCUMENTO))?$datos[0]->DOCUMENTO:"";
		$tipo_documento = (isset($datos[0]->TIPO_DOCUMENTO))?$datos[0]->TIPO_DOCUMENTO:"";
		$obs_agente = (isset($datos[0]->OBS_AGENTE))?$datos[0]->OBS_AGENTE:"";
		$calle = (isset($datos[0]->CALLE))?$datos[0]->CALLE:"";
		$altura = (isset($datos[0]->ALTURA))?$datos[0]->ALTURA:"";
		$piso = (isset($datos[0]->PISO))?$datos[0]->PISO:"";
		$departamento = (isset($datos[0]->DEPARTAMENTO))?$datos[0]->DEPARTAMENTO:"";
		$provincia = (isset($datos[0]->PROVINCIA))?$datos[0]->PROVINCIA:"";
		$localidad = (isset($datos[0]->LOCALIDAD))?$datos[0]->LOCALIDAD:"";
		$cp = (isset($datos[0]->CP))?$datos[0]->CP:"";
		//apellido, nombre y email pueden ser distintos
		$nombre_datos = (isset($datos[0]->NOMBRE))?$datos[0]->NOMBRE:"";
		$apellido_datos = (isset($datos[0]->APELLIDO))?$datos[0]->APELLIDO:"";
		$email_datos = (isset($datos[0]->EMAIL))?$datos[0]->EMAIL:"";
		
		if ($nombre_datos == $nombre && $apellido_datos == $apellido && $email_datos == $email)
			$mismosdatos = "1";
		
		
		$EXENTOPERCEPCION = (isset($datos[0]->EXENTOPERCEPCION))?$datos[0]->EXENTOPERCEPCION:"";
		$TASAEXENCION = (isset($datos[0]->TASAEXENCION))?$datos[0]->TASAEXENCION:"";
		$FECHADESDEEXENTO = (isset($datos[0]->FECHADESDEEXENTO))?$datos[0]->FECHADESDEEXENTO:"";
		if ($FECHADESDEEXENTO != ""){
			$vvalor = explode("-",$FECHADESDEEXENTO);
			$FECHADESDEEXENTO = $vvalor[2] . "/" . $vvalor[1] . "/" . $vvalor[0];
		}
		$FECHAHASTAEXENTO = (isset($datos[0]->FECHAHASTAEXENTO))?$datos[0]->FECHAHASTAEXENTO:"";
		if ($FECHAHASTAEXENTO != ""){
			$vvalor = explode("-",$FECHAHASTAEXENTO);
			$FECHAHASTAEXENTO = $vvalor[2] . "/" . $vvalor[1] . "/" . $vvalor[0];
		}
		$NROCERTIFICADOEXENCION = (isset($datos[0]->NROCERTIFICADOEXENCION))?$datos[0]->NROCERTIFICADOEXENCION:"";
		
	}
	
	if (($msgRequerido == "")||($tienedatos == "1")){
		$msgRequerido = "Datos adicionales de facturaci&oacute;n";		
	} else {
		$redirectenvio = "1";
		$claseReq = "hReq";
	}
	
	$nombre = preg_replace("/\r\n|\n\r|\r|\n/",'',$nombre); $nombre = str_replace("'","",$nombre); $nombre = str_replace('"',"",$nombre);
	$apellido = preg_replace("/\r\n|\n\r|\r|\n/",'',$apellido); $apellido = str_replace("'","",$apellido); $apellido = str_replace('"',"",$apellido);
	$telefono = preg_replace("/\r\n|\n\r|\r|\n/",'',$telefono); $telefono = str_replace("'","",$telefono); $telefono = str_replace('"',"",$telefono);
	$email = preg_replace("/\r\n|\n\r|\r|\n/",'',$email); $email = str_replace("'","",$email); $email = str_replace('"',"",$email);
	$condicion_impositiva = preg_replace("/\r\n|\n\r|\r|\n/",'',$condicion_impositiva); $condicion_impositiva = str_replace("'","",$condicion_impositiva); $condicion_impositiva = str_replace('"',"",$condicion_impositiva);
	$documento = preg_replace("/\r\n|\n\r|\r|\n/",'',$documento); $documento = str_replace("'","",$documento); $documento = str_replace('"',"",$documento);
	$obs_agente = preg_replace("/\r\n|\n\r|\r|\n/",'',$obs_agente); $obs_agente = str_replace("'","",$obs_agente); $obs_agente = str_replace('"',"",$obs_agente);
	$calle = preg_replace("/\r\n|\n\r|\r|\n/",'',$calle); $calle = str_replace("'","",$calle); $calle = str_replace('"',"",$calle);
	$altura = preg_replace("/\r\n|\n\r|\r|\n/",'',$altura); $altura = str_replace("'","",$altura); $altura = str_replace('"',"",$altura);
	$piso = preg_replace("/\r\n|\n\r|\r|\n/",'',$piso); $piso = str_replace("'","",$piso); $piso = str_replace('"',"",$piso);
	$departamento = preg_replace("/\r\n|\n\r|\r|\n/",'',$departamento); $departamento = str_replace("'","",$departamento); $departamento = str_replace('"',"",$departamento);
	$cp = preg_replace("/\r\n|\n\r|\r|\n/",'',$cp); $cp = str_replace("'","",$cp); $cp = str_replace('"',"",$cp);
	$nombre_datos = preg_replace("/\r\n|\n\r|\r|\n/",'',$nombre_datos); $nombre_datos = str_replace("'","",$nombre_datos); $nombre_datos = str_replace('"',"",$nombre_datos);
	$apellido_datos = preg_replace("/\r\n|\n\r|\r|\n/",'',$apellido_datos); $apellido_datos = str_replace("'","",$apellido_datos); $apellido_datos = str_replace('"',"",$apellido_datos);
	$email_datos = preg_replace("/\r\n|\n\r|\r|\n/",'',$email_datos); $email_datos = str_replace("'","",$email_datos); $email_datos = str_replace('"',"",$email_datos);

?>
<script>
//V20181207GC
var redirectenvio = "<?php echo $redirectenvio; ?>";
var redireccion = "/<?php echo $redireccion; ?>";
var localidad_edit = "";
var url= "{{ url('/') }}";
var urllogout = "{{ url('/logout') }}";
var urldashboard = "{{ url('/dashboard') }}"; var urlmessage_home = "{{ url('/message-home') }}"; /* add message_home kb-132 */
var eltoken = "<?php echo csrf_token() ?>";
var hashtipodocumento = new Object();
	hashtipodocumento[""] = "";
var hashtipodocumentocodigo = new Object();
var condicion_impositiva = "<?php echo $condicion_impositiva; ?>";
var NROCERTIFICADOEXENCION = "<?php echo $NROCERTIFICADOEXENCION; ?>";
var tienedatos = "<?php echo $tienedatos; ?>";
	hashtipodocumentocodigo[""] = "";
	hashtipodocumentocodigo["DNI"] = "";
	 @foreach ($tipodocumentos as $tipodocumento)
		hashtipodocumento["{{ $tipodocumento->ID }}"] = "{{ $tipodocumento->CODIGO }}";
		hashtipodocumentocodigo["{{ $tipodocumento->CODIGO }}"] = "{{ $tipodocumento->ID }}";
	 @endforeach
	 
function editMode(){
	if (tienedatos == "1"){
		$("#email").val("<?php echo $email_datos; ?>");
		$("#condicion_impositiva").val("<?php echo $condicion_impositiva; ?>");
		checkCondImpo("<?php echo $condicion_impositiva; ?>");
		$("#telefono").val("<?php echo $telefono; ?>");
		$("#obs_agente").val("<?php echo $obs_agente; ?>");
		$("#documento").val("<?php echo $documento; ?>");
		$("#calle").val("<?php echo $calle; ?>");
		$("#altura").val("<?php echo $altura; ?>");
		$("#piso").val("<?php echo $piso; ?>");
		$("#departamento").val("<?php echo $departamento; ?>");
		$("#provincia").val("<?php echo $provincia; ?>");
		localidad_edit = "<?php echo $localidad; ?>";
		cambioProvincia();
		$("#cp").val("<?php echo $cp; ?>");
		if ("<?php echo $mismosdatos; ?>" == "1")
			document.getElementById("chkmismosdatos").checked = true;
		$("#tipo_documento").val("<?php echo $tipo_documento; ?>");
		cambiarTipoDoc();
		$("#nombre").val("<?php echo $nombre_datos; ?>");
		$("#apellido").val("<?php echo $apellido_datos; ?>");
				
		$("#esexento").val("<?php echo $EXENTOPERCEPCION; ?>");
		checkEsExento($("#esexento").val());
		$("#tasaExencion").val("<?php echo $TASAEXENCION; ?>");
		$("#fechaInicioExento").val("<?php echo $FECHADESDEEXENTO; ?>");
		$("#fechaHastaExento").val("<?php echo $FECHAHASTAEXENTO; ?>");
		$("#nroCertificadoExencion").val(NROCERTIFICADOEXENCION);
	} else {
		checkMismosDatos(1);
		$(".grupoexentopercep").hide()
		$(".grupovaloresexento").hide()
		$("#esexento").val("0");
		checkEsExento(0);
	}
}
</script>
<script src="{{ asset('js/cliente/datosadic.js') }}?r={{ config('version.v') }}"></script>
	<input type="hidden" id="documentohidden" value="" />
	<input type="hidden" id="cuilok" value="" />
	<input type="hidden" id="alerta3" value="" />
	<input type="hidden" id="alerta2" value="" />
	{{--  div de ayuda que se activa con mouseover o focus  --}}
	<link rel="stylesheet" href="{{ asset('css/ayudita.css') }}" type="text/css">
	<div class="ayuda" id="divayudacont">
		<div id="divayuda" class="alert alert-info fade in alert-dimissable alert-success mensaje" style="width:90%;margin:0 auto;">
			<div id="divmensaje"></div>
		</div>
	</div>
	<div class="row">
		<div>
			<h1 class="page-header"><!--span class="fa fa-credit-card fa-fw" style="float:left;font-size:2em;vertical-align:middle;color:#aaa;margin-top:-7px"></span-->Mis datos de facturación</h1>
		</div>
		<div class="panel panel-default">
			<div class="panel-heading <?php echo $claseReq; ?>">
				<?php echo $msgRequerido; ?>
			</div>        
			<div class="panel-body">
				<!--h3><?php echo $msgRequerido; ?></h3-->
				{{ csrf_field() }}
				<input type="hidden" id="nombre_hidden" value="<?php echo $nombre; ?>" />
				<input type="hidden" id="apellido_hidden" value="<?php echo $apellido; ?>" />
				<input type="hidden" id="email_hidden" value="<?php echo $email; ?>" />
				<!--div class="row row-div dvsep" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div-->
				<div class="form-group divMismosDatos">
					<div class="col-sm-20">
						<div class=" checkbox v-alineacion checkbox_envio" class="form-control" >
							<input  type="checkbox" id="chkmismosdatos" onclick="checkMismosDatos();"  />
							<label  for="chkmismosdatos" class="form-control" id="lblmismodatos" ayuda="Si tildás aquí rellenarás los datos de facturación con los mismos de tu usuario" style="font-weight:bold">
								¿Mismos datos de registro?
							</label>
						</div>
					</div>
				</div>
				<!--div class="row row-div dvsep" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div-->
				<div class="form-group">
					<label class="col-sm-2 control-label">Tipo de documento</label><span class="col-sm-1 spReqs" >*</span>
					<div class="col-sm-3">
						 <select ayuda="Tipo de documento: Ej.@foreach ($tipodocumentos as $tipodocumento) {{$tipodocumento->DESCRIPCION}}, @endforeach etc." class="form-control" name="tipo_documento" id="tipo_documento"  onchange="cambiarTipoDoc();" class="form-control">
							 <option value="" selected="selected">Seleccionar...</option>
							 @foreach ($tipodocumentos as $tipodocumento)
									<option value="{{ $tipodocumento->ID }}">{{ $tipodocumento->DESCRIPCION }}</option>
							 @endforeach
						</select>
					</div>
					<label class="col-sm-2 control-label clsTipoDocumentoTxt">DNI</label><span class="col-sm-1 spReqs" >*</span>
					<div class="col-sm-3">
						<input ayuda="Número de documento a quien se facturará el servicio. Sin puntos intermedios" type="text" name="documento" id="documento" class="form-control" value="" maxlength="11" />
					</div>
				</div>
				<div class="row row-div dvsep" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<div class="form-group">
					<label class="col-sm-2 control-label cksApellidoRazonSocial">Apellido</label><span class="col-sm-1 spReqs" >*</span>   
					<div class="col-sm-3">
						<input ayuda="Ingresá el apellido a quien se le facturará" type="text" name="apellido" id="apellido" class="form-control" value="" maxlength="30" />
					</div>
					<label class="col-sm-2 control-label claseNombre">Nombre</label><span class="col-sm-1 spReqs" >*</span>   
					<div class="col-sm-3 claseNombre">
						<input ayuda="Nombre a quien se le facturará" type="text" name="nombre" id="nombre" class="form-control" value="" maxlength="30" />
					</div>
				</div>
				<div class="row row-div dvsep" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<div class="form-group">
					<label class="col-sm-2 control-label">Correo Electr&oacute;nico</label><span class="col-sm-1 spReqs" >*</span>   
					<div class="col-sm-3">
						<input ayuda="Email de contacto" type="text" name="email" id="email" class="form-control" value="" maxlength="190" />
					</div>
					<label class="col-sm-2 control-label">Tel&eacute;fono</label><span class="col-sm-1 spReqs" >*</span>   
					<div class="col-sm-3">
						<input ayuda="Teléfono de contacto" type="text" name="telefono" id="telefono" class="form-control" value="" maxlength="15" />
					</div>
				</div>
				<div class="row row-div dvsep" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<div class="form-group">
					<label class="col-sm-2 control-label">Condici&oacute;n impositiva</label><span class="col-sm-1 spReqs" >*</span>
					<div class="col-sm-3">
						 <select onchange="checkCondImpo(this.value);" class="form-control" name="condicion_impositiva" id="condicion_impositiva" class="form-control" ayuda="Condición impositiva de la persona o empresa a quien se le facturará el servicio" >
							 <!--option value="" selected="selected">Seleccionar...</option-->
							 @foreach ($condicionimp as $condimp)
									<option value="{{ $condimp->CODIGO }}">{{ $condimp->DESCRIPCION }}</option>
							@endforeach
						</select>
					</div>
				</div>
				<div class="row row-div dvsep grupoAgentePercepcion" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<div class="form-group grupoAgentePercepcion">
					<label class="col-sm-2 control-label label_obs_agente">RG</label><span class="col-sm-1 spReqs" >*</span>   
					<div class="col-sm-3 dv_obs_agente">
						<input ayuda="Observaciones que consideres conveniente hacer respecto de Agente de percepción de IVA" type="text" name="obs_agente" id="obs_agente" class="form-control" value="" maxlength="100" />
					</div>
				</div>
				<div class="row row-div dvsep grupoexentopercep" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<div class="form-group grupoexentopercep">
					<label class="col-sm-2 control-label">Exento de percepci&oacute;n</label><span class="col-sm-1 spReqs" >*</span>
					<div class="col-sm-3">
						 <select ayuda="Indicá si es exento de percepción" class="form-control" name="esexento" id="esexento" onchange="checkEsExento(this.value);" class="form-control">
							<option value="" selected="selected">Seleccionar...</option>
							<option value="1" >Si</option>
							<option value="0" >No</option>
						</select>
					</div>
				</div>
				<!-- ************************************ VERIFICACION SI NO ES EXENTO ********************************************** -->
				<div class="row row-div dvsep grupovaloresexento" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<div class="form-group grupovaloresexento">
					<label class="col-sm-2 control-label">Nro Certificado Exenci&oacute;n</label><span class="col-sm-1 spReqs" >*</span>   
					<div class="col-sm-3">
						<input ayuda="es un certificado que habilita la exención por el periodo que se indica" type="text" name="nroCertificadoExencion" id="nroCertificadoExencion" class="form-control" value="" maxlength="15" />
					</div>
					<label class="col-sm-2 control-label">Tasa exenci&oacute;n</label><span class="col-sm-1 spReqs" >*</span>
					<div class="col-sm-3">
						<input ayuda="Porcentaje de exención de Perc. IVA y/o IIBB" type="text" name="tasaExencion" id="tasaExencion" class="form-control" value="" maxlength="10" />
					</div>
				</div>
				<div class="row row-div dvsep grupovaloresexento" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<div class="form-group grupovaloresexento">
					<label class="col-sm-2 control-label">Fecha de Inicio Exento</label><span class="col-sm-1 spReqs" >*</span>   
					<div class="col-sm-2">
						<input ayuda="Fecha de inicio cliente exento de IVA y/o IIBB" maxlength="10" readonly type="text" name="fechaInicioExento" id="fechaInicioExento" class="form-control" value="" />
					</div>
					<label class="col-sm-3 control-label">Fecha de fin Exento</label><span class="col-sm-1 spReqs" >*</span>
					<div class="col-sm-2">
						<input ayuda="Fecha de fin cliente exento de IVA y/o IIBB" maxlength="10" readonly type="text" name="fechaHastaExento" id="fechaHastaExento" class="form-control" value="" />
					</div>
				</div>
				<!-- ************************************ END VERIFICACION SI NO ES EXENTO ********************************************** -->
				<div class="row row-div dvsep" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<div class="row row-div dvsep20" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<h4>Domicilio</h4>
				<div class="row row-div dvsep20" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<div class="form-group">
					<label class="col-sm-2 control-label">Calle</label><span class="col-sm-1 spReqs" >*</span>   
					<div class="col-sm-3">
						<input ayuda="Calle del domicilio de facturación" type="text" name="calle" id="calle" class="form-control" value="" maxlength="30" />
					</div>
					<label class="col-sm-2 control-label">Altura</label><span class="col-sm-1 spReqs" >*</span>   
					<div class="col-sm-3">
						<input ayuda="Número del domicilio de facturación" type="text" name="altura" id="altura" class="form-control" value="" maxlength="5" />
					</div> 
				</div>
				<div class="row row-div dvsep" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<div class="form-group">
					<label class="col-sm-2 control-label">Piso</label>   
					<div class="col-sm-3">
						<input ayuda="Piso del domicilio de facturación" type="text" name="piso" id="piso" class="form-control" value="" maxlength="2" />
					</div>
					<label class="col-sm-2 control-label">Departamento</label>   
					<div class="col-sm-3">
						<input ayuda="Departamento del domicilio de facturación" type="text" name="departamento" id="departamento" class="form-control" value="" maxlength="3" />
					</div>
				</div>
				<div class="row row-div dvsep" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<div class="form-group">
					<label class="col-sm-2 control-label">Provincia</label><span class="col-sm-1 spReqs" >*</span>
					<div class="col-sm-3">
						 <select ayuda="Provincia del domicilio de facturación" class="form-control" name="origen_provincia" id="provincia"  class="form-control">
							 <option value="" selected="selected">Seleccionar...</option>
							 @foreach ($provincias as $provincia)
									<option value="{{ $provincia['codigo'] }}">{{ $provincia['nombre'] }}</option>
							 @endforeach
						</select>
					</div>
					<label class="col-sm-2 control-label">Localidad</label><span class="col-sm-1 spReqs" >*</span>   
					<div class="col-sm-3">
						<select ayuda="Localidad del domicilio de facturación" class="form-control" name="origen_localidad" id="localidad" class="form-control">
							<option value="" selected="selected">Seleccionar...</option>
						</select>
					</div>
				</div>
				<div class="row row-div dvsep" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<div class="form-group">
					<label class="col-sm-2 control-label">C&oacute;digo postal</label><span class="col-sm-1 spReqs" >*</span>   
					<div class="col-sm-2">
						<input ayuda="Código postal del domicilio. Solo los 4 números, por ejemplo: 1842 " type="text" name="cp" id="cp" class="form-control" value="" maxlength="4" onchange="checkcp();" />
					</div>
				</div>
				<div class="row row-div dvsep" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<button style="float:right;" id="botonGuardar" class="btn btn-success btnguardar" onclick="guardarDatos();" ><!--i class="fa fa-btn fa-check"></i--> Guardar datos</button>
				<br/>
				<div class='dv-comment' ></div>
			</div>
        </div>   
	</div>	
  <!-- MODALS GENERICOS -->
  <!--div class="modal fade" id="myModalGenerico" role="dialog" el face trae problemas con el loading-->
  <div class="modal fade" id="myModalGenerico" role="dialog">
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
  <div class="modal" id="modalLoading" role="dialog">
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
  <script src="{{ asset('js/ayudita.js') }}"></script>
	<script>
		function preValidaCuil(){
		  
			$("#cuilok").val("");
			$('#documentohidden').val($('#documento').cleanVal());
			fnValidaCuil("documentohidden");
			if ($("#cuilok").val().toUpperCase() != "SI")
				alert2("El CUIT/CUIL " + $('#documento').val() + " no es v&aacute;lido","$('#documento').val('');");
		  
		}
		$('document').ready(function(){
			
			$('#apellido').mask('XXXXXXXXXXXXXXXXXXXXXXXXXXXXXX', {'translation': {
				X: {pattern: /[A-Za-z ÑñáéíóúÁÉÍÓÚ]/}
			  }
			});
			
			$('#nombre').mask('XXXXXXXXXXXXXXXXXXXXXXXXXXXXXX', {'translation': {
				X: {pattern: /[A-Za-z ÑñáéíóúÁÉÍÓÚ]/}
			  }
			});
			$('#calle').mask('XXXXXXXXXXXXXXXXXXXXXXXXXXXXXX', {'translation': {
				X: {pattern: /[A-Za-z0-9 ÑñáéíóúÁÉÍÓÚ]/}
			  }
			});
						
    		$('#altura').mask('00000');
    		$('#cp').mask('0000');
			$('#telefono').mask('000000000000000');
    		$('#documento').mask('00-00000000-0');
    		$('#piso').mask('AA');
			if (tienedatos == "0"){
				$("#telefono").val("<?php echo $telefono; ?>");
			}
			/*
			$('#documento').on('blur keydown', function(e) {
				var keyCode = e.keyCode || e.which; 
				var t = e.type;
				if (t == 'blur'){
					e.preventDefault();
					//
				} else if (t == 'keydown') {

					if (keyCode == 13) {
						e.preventDefault();
						preValidaCuil();
					}
				}
				
			});*/
			
		})  
	</script>
  <!-- END LOADING-->
  <!-- END MODALS -->
@endsection
