@extends('layouts.app_correo')
@section('content')
<style>.dvsep{height:40px;}.dvsep20{height:20px;}.control-label{text-align:right;}.hReq{font-weight:bold;color:red !important;}</style>
<?php 
	$nombre = "";
	$apellido = "";
	$telefono = "";
	$email = "";
	$condicion_impositiva = "";
	$documento = "";
	$agente = "";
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
	
	$claseReq = "hNoReq";
	$redirectenvio = "0";
	if ($msgRequerido == ""){
		$msgRequerido = "Datos adicionales de facturaci&oacute;n";		
	} else {
		$redirectenvio = "1";
		$claseReq = "hReq";
	}
	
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
		$agente = (isset($datos[0]->AGENTE))?$datos[0]->AGENTE:"";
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
		
	}
	$nombre = preg_replace("/\r\n|\n\r|\r|\n/",'',$nombre); $nombre = str_replace("'","",$nombre); $nombre = str_replace('"',"",$nombre);
	$apellido = preg_replace("/\r\n|\n\r|\r|\n/",'',$apellido); $apellido = str_replace("'","",$apellido); $apellido = str_replace('"',"",$apellido);
	$telefono = preg_replace("/\r\n|\n\r|\r|\n/",'',$telefono); $telefono = str_replace("'","",$telefono); $telefono = str_replace('"',"",$telefono);
	$email = preg_replace("/\r\n|\n\r|\r|\n/",'',$email); $email = str_replace("'","",$email); $email = str_replace('"',"",$email);
	$condicion_impositiva = preg_replace("/\r\n|\n\r|\r|\n/",'',$condicion_impositiva); $condicion_impositiva = str_replace("'","",$condicion_impositiva); $condicion_impositiva = str_replace('"',"",$condicion_impositiva);
	$documento = preg_replace("/\r\n|\n\r|\r|\n/",'',$documento); $documento = str_replace("'","",$documento); $documento = str_replace('"',"",$documento);
	$agente = preg_replace("/\r\n|\n\r|\r|\n/",'',$agente); $agente = str_replace("'","",$agente); $agente = str_replace('"',"",$agente);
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
<script type="text/javascript" src="{{ asset('js/validate.js') }}"></script>
<script>
var redirectenvio = "<?php echo $redirectenvio; ?>";
function checkCondImpo(valor){
	$("#agente").val("");
	$("#obs_agente").val("");
	$("#label_obs_agente").hide();
	$("#dv_obs_agente").hide();
	
	if (valor == "RI"){
		$(".sepAgentePercepcion").show();
		$(".grupoAgentePercepcion").show();
		$(".label_obs_agente").hide();
		$(".dv_obs_agente").hide();
	} else {
			$(".sepAgentePercepcion").hide();
			$(".grupoAgentePercepcion").hide();
	}
}
function checkAgentePerc(valor){
	$("#obs_agente").val("");
	if (valor == "1"){
		$(".label_obs_agente").show();
		$(".dv_obs_agente").show();
	} else {
			$(".label_obs_agente").hide();
			$(".dv_obs_agente").hide();
	}	
}
function checkMismosDatos(opcion){
	if ((document.getElementById("chkmismosdatos").checked) || (opcion == true)){
		$("#nombre").val($("#nombre_hidden").val());
		$("#apellido").val($("#apellido_hidden").val());
		$("#email").val($("#email_hidden").val());
	}else {
			$("#nombre").val("");
			$("#apellido").val("");
			$("#email").val("");
	}
}
var localidad_edit = "";
function guardarDatos(){
	var inputs = "nombre,apellido,condicion_impositiva,telefono,documento,calle,altura,provincia,localidad,cp";
	var inputslabel = "Nombre,Apellido,Condicion impositiva,Telefono,CUIT/CUIL/DNI,Calle,Altura,Provincia,Localidad,Cod.Postal";
	var mensaje = "";
	
	inputs = inputs.split(",");
	inputslabel = inputslabel.split(",");
	for (var i=0;i<inputs.length;i++){
		if (myTrim($("#"+inputs[i]).val()) == "")
			mensaje += inputslabel[i] + "<br/>";
	}
	
	if (validar_numero2($("#telefono").val()) == false)
	mensaje += "Debe ingresar un tel&eacute;fono v&aacute;lido<br/>";

	if ( ($("#condicion_impositiva").val() == "RI") && ($("#agente").val() == "") )
	mensaje += "Debe ingresar Agente de percepcion IVA<br/>";

	if ( ($("#condicion_impositiva").val() == "RI") && ($("#agente").val() == "1") && ($("#obs_agente").val() == "") )
	mensaje += "Debe ingresar una Observacion para el agente de percepcion IVA<br/>";
	
	if (validarMail() == false)
	mensaje += "Debe ingresar un Email valido<br/>";

	if ($("#documento").val().length > 0 && $("#documento").val().length < 11){
		if ( ($("#documento").val().length > 8) || ($("#documento").val().length < 7) || (validar_numero2($("#documento").val()) == false) )
		mensaje += "Debe ingresar un DNI valido<br/>";

	}	else	{
				fnValidaCuil("documento");
				if ($("#cuilok").val() == "no")
					mensaje += "Debe ingresar un CUIT/CUIL valido<br/>";
				}

	if (mensaje != ""){
		alert2("Ingrese los siguientes campos<br/>" + mensaje);
	} else 	{
			loading();
			var poststr = '_token = <?php echo csrf_token() ?>';
			poststr += '&nombre=' + $("#nombre").val();
			poststr += '&apellido=' + $("#apellido").val();
			poststr += '&email=' + $("#email").val();
			poststr += '&telefono=' + $("#telefono").val();
			poststr += '&condicion_impositiva=' + $("#condicion_impositiva").val();
			poststr += '&agente=' + $("#agente").val();
			poststr += '&obs_agente=' + $("#obs_agente").val();
			poststr += '&documento=' + $("#documento").val();
			poststr += '&calle=' + $("#calle").val();
			poststr += '&altura=' + $("#altura").val();
			poststr += '&piso=' + $("#piso").val();
			poststr += '&departamento=' + $("#departamento").val();
			poststr += '&provincia=' + $("#provincia").val();
			poststr += '&localidad=' + $("#localidad").val();
			poststr += '&cp=' + $("#cp").val();
			var url= "{{ url('/') }}";
			window.jQuery.ajax({
			type: "POST",
			url: url + '/datosadicSet',
			data: poststr,
			dataType: 'json',
			success: function(result){
				unloading();
				var mensaje = "";
				if (result == undefined || result.msg == undefined)
					mensaje = "Hubo un error, intentelo nuevamente.";
				else
					mensaje = result.msg;
				if (redirectenvio == "1")
					alert2(mensaje,'recarga()');
				else alert2(mensaje);
			},
			error: function(XMLHttpRequest, textStatus, errorThrown){
				unloading();
				on_error_session(XMLHttpRequest, textStatus, errorThrown);
			},
			dataFilter: function (data, type) { return data; }
			});
		
		}
}
function recarga(){
	window.location.href = "/<?php echo $redireccion; ?>";
}
function editMode(){
	if ("<?php echo $tienedatos; ?>" == "1"){
		$("#nombre").val("<?php echo $nombre_datos; ?>");
		$("#apellido").val("<?php echo $apellido_datos; ?>");
		$("#email").val("<?php echo $email_datos; ?>");
		$("#condicion_impositiva").val("<?php echo $condicion_impositiva; ?>");
		checkCondImpo("<?php echo $condicion_impositiva; ?>");
		$("#telefono").val("<?php echo $telefono; ?>");
		$("#agente").val("<?php echo $agente; ?>");
		checkAgentePerc("<?php echo $agente; ?>");
		$("#obs_agente").val("<?php echo $obs_agente; ?>");
		$("#documento").val("<?php echo $documento; ?>");
		$("#calle").val("<?php echo $documento; ?>");
		$("#altura").val("<?php echo $documento; ?>");
		$("#piso").val("<?php echo $documento; ?>");
		$("#departamento").val("<?php echo $documento; ?>");
		$("#provincia").val("<?php echo $provincia; ?>");
		localidad_edit = "<?php echo $localidad; ?>";
		cambioProvincia();
		$("#cp").val("<?php echo $cp; ?>");
		if ("<?php echo $mismosdatos; ?>" == "1")
		document.getElementById("chkmismosdatos").checked = true;
	}
}
function cambioProvincia(){
		var provincia = jQuery('#provincia').val();
		if (provincia == "") return;
		var url= "{{ url('/') }}";
		$("#localidad").html('<option value="" id="optionlocdefault" selected="selected">Cargando...</option>');
		jQuery.ajax({
			type: "get",
			url: url+'/localidades/'+provincia,
			data:'_token = <?php echo csrf_token() ?>',
			success: function( msg ) {
			   for(var i = 0; i< msg.length; i++ ){
					 $("#localidad").append("<option value= "+msg[i].codigo+">"+msg[i].nombre+"</option>");
			   }
			   $("#optionlocdefault").html("Seleccionar...");
			   if (localidad_edit != ""){
				   $("#localidad").val(localidad_edit);
				   localidad_edit = "";
			   }
			}
		});
}
jQuery(document).ready(function(){
	$.ajaxSetup({    
	//headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}
	headers: {'X-CSRF-TOKEN': '<?php echo csrf_token() ?>'}
	});
	jQuery("#provincia" ).change(function () {
		cambioProvincia();
	});
	document.getElementById("chkmismosdatos").checked = false;
	$("#nombre").val("");
	$("#apellido").val("");
	$("#email").val("");
	$("#telefono").val("");
	$("#condicion_impositiva").val("");
	$("#agente").val("");
	$("#obs_agente").val("");
	$("#documento").val("");
	$("#calle").val("");
	$("#altura").val("");
	$("#piso").val("");
	$("#departamento").val("");
	$("#provincia").val("");
	$("#localidad").val("");
	$("#cp").val("");
	checkCondImpo("<?php echo $condicion_impositiva; ?>");
	checkAgentePerc("<?php echo $agente; ?>");
	editMode();
});
</script>
	<input type="hidden" id="cuilok" value="" />
	<input type="hidden" id="alerta3" value="" />
	<input type="hidden" id="alerta2" value="" />
	<div class="row">
		<div><h1 class="page-header">Facturaci&oacute;n</h1></div>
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
				<div class="row row-div dvsep" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<div class="form-group">
					<label class="col-sm-5 control-label">&iquest;Mismos datos de registro&#63;</label>   
					<div class="col-sm-4">
						<input type="checkbox" id="chkmismosdatos" onclick="checkMismosDatos();" />
					</div>
				</div>
				<div class="row row-div dvsep" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<div class="form-group">
					<label class="col-sm-2 control-label">Nombre</label>   
					<div class="col-sm-4">
						<input type="text" name="nombre" id="nombre" class="form-control" value="" maxlength="190" />
					</div>
					<label class="col-sm-1 control-label">Apellido</label>   
					<div class="col-sm-4">
						<input type="text" name="apellido" id="apellido" class="form-control" value="" maxlength="190" />
					</div>
				</div>
				<div class="row row-div dvsep" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<div class="form-group">
					<label class="col-sm-2 control-label">Email</label>   
					<div class="col-sm-4">
						<input type="text" name="email" id="email" class="form-control" value="" maxlength="190" />
					</div>
					<label class="col-sm-1 control-label">Tel&eacute;fono</label>   
					<div class="col-sm-4">
						<input type="text" name="telefono" id="telefono" class="form-control" value="" maxlength="10" />
					</div>
				</div>
				<div class="row row-div dvsep" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<div class="form-group">
					<label class="col-sm-2 control-label">Condici&oacute;n impositiva</label>
					<div class="col-sm-4">
						 <select class="form-control" name="condicion_impositiva" id="condicion_impositiva" onchange="checkCondImpo(this.value);"  class="form-control">
							 <option value="" selected="selected">Seleccionar...</option>
							 @foreach ($condicionimp as $condimp)
									<option value="{{ $condimp->CODIGO }}">{{ $condimp->DESCRIPCION }}</option>
							@endforeach
						</select>
					</div>
				</div>
				<div class="row row-div dvsep sepAgentePercepcion" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<div class="form-group grupoAgentePercepcion">
					<label class="col-sm-2 control-label">Agente de percepci&oacute;n IVA</label>
					<div class="col-sm-4">
						 <select class="form-control" name="agente" id="agente" onchange="checkAgentePerc(this.value);" class="form-control">
							<option value="" selected="selected">Seleccionar...</option>
							<option value="1" >Si</option>
							<option value="0" >No</option>
						</select>
					</div>
					<label class="col-sm-1 control-label label_obs_agente">Observaci&oacute;n</label>   
					<div class="col-sm-4 dv_obs_agente">
						<input type="text" name="obs_agente" id="obs_agente" class="form-control" value="" maxlength="100" />
					</div>
				</div>
				<div class="row row-div dvsep" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<div class="form-group">
					<label class="col-sm-2 control-label">CUIT/CUIL/DNI</label>
					<div class="col-sm-4">
						<input type="text" name="documento" id="documento" class="form-control" value="" maxlength="14" />
					</div>
				</div>
				<div class="row row-div dvsep20" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<h4>Domicilio</h4>
				<div class="row row-div dvsep20" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<div class="form-group">
					<label class="col-sm-2 control-label">Calle</label>   
					<div class="col-sm-4">
						<input type="text" name="calle" id="calle" class="form-control" value="" maxlength="100" />
					</div>
					<label class="col-sm-1 control-label">Altura</label>   
					<div class="col-sm-4">
						<input type="text" name="altura" id="altura" class="form-control" value="" maxlength="25" />
					</div>
				</div>
				<div class="row row-div dvsep" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<div class="form-group">
					<label class="col-sm-2 control-label">Piso</label>   
					<div class="col-sm-4">
						<input type="text" name="piso" id="piso" class="form-control" value="" maxlength="25" />
					</div>
					<label class="col-sm-1 control-label">Dpto.</label>   
					<div class="col-sm-4">
						<input type="text" name="departamento" id="departamento" class="form-control" value="" maxlength="3" />
					</div>
				</div>
				<div class="row row-div dvsep" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<div class="form-group">
					<label class="col-sm-2 control-label">Provincia</label>
					<div class="col-sm-4">
						 <select class="form-control" name="origen_provincia" id="provincia"  class="form-control">
							 <option value="" selected="selected">Seleccionar...</option>
							 @foreach ($provincias as $provincia)
									<option value="{{ $provincia['codigo'] }}">{{ $provincia['nombre'] }}</option>
							@endforeach
						</select>
					</div>
					<label class="col-sm-1 control-label">Localidad</label>   
					<div class="col-sm-4">
						<select class="form-control" name="origen_localidad" id="localidad" class="form-control">
							<option value="" selected="selected">Seleccionar...</option>
						</select>
					</div>
				</div>
				<div class="row row-div dvsep" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<div class="form-group">
					<label class="col-sm-2 control-label">C&oacute;digo postal</label>   
					<div class="col-sm-2">
						<input type="text" name="cp" id="cp" class="form-control" value="" maxlength="8" />
					</div>
				</div>
				<div class="row row-div dvsep" id="row_4"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<!--button class="btn btn-primary" onclick="guardarDatos();" >Guardar datos</button-->
				<button class="btn btn-success" onclick="guardarDatos();" >Guardar datos</button>
				
				<br/>
				<div class='dv-comment' ></div>
                  
                        
			</div>
        </div>   
	</div>
  <!-- MODALS GENERICOS -->
  <!--div class="modal fade" id="myModalGenerico" role="dialog" el face trae problemas con el loading-->
  <div class="modal fade" id="myModalGenerico" role="dialog">
    <div class="modal-dialog modal-sm">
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
  <!-- END LOADING-->
  <!-- END MODALS -->
@endsection
