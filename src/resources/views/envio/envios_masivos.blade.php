@extends('layouts.app_correo')
@section('content')
<style>.divEnvios{padding-bottom:10px;}.tdBotModDup{display:none;}.thBotModDup{display:none;}</style>
<script>
var sinEnviosMsg = "No hay env&iacute;os masivos precargados";
jQuery(document).ready(function(){
	$.ajaxSetup({
	headers: {'X-CSRF-TOKEN': '<?php echo csrf_token() ?>'}
	});
	if ($("#cant_envios").val() == "0") {
		$(".divEnvios").html(sinEnviosMsg);
	}	else 	{
					var elem = document.getElementsByName("chk_envios");
					for (var i=0;i<elem.length;i++){
						elem[i].checked = false;
					}
				}
});
var templateurl = "envio-masivo";
var eltoken = "<?php echo csrf_token() ?>";
var laurl= "{{ url('/') }}";
function activa_y_redirecciona(){
	var poststr = '_token='+eltoken;
	poststr += '&ids=' + obtenerIds();
	loading();
	window.jQuery.ajax({
	type: "POST",
	url: laurl + '/envios-activa',
	data: poststr,
	dataType: 'json',
	success: function(result){
		var mensaje = "";
		if (result == undefined || result.msg == undefined)
			mensaje = "Ups! algo pasó, por favor intentalo nuevamente.";
		else
			mensaje = result.msg;
		unloading();
		if (result.error == 1){
			alert2(mensaje);
		}else	{
				//document.getElementById("form_ir_pedido").submit();
				window.location.href = "{{ url('/envio') }}";
				}
	},
	error: function(XMLHttpRequest, textStatus, errorThrown){
		unloading();
		on_error_session(XMLHttpRequest, textStatus, errorThrown);
	},
	dataFilter: function (data, type) { return data; }
	});	
}
function activarSel(){
	if (obtenerIds() == ""){
		alert2("Debes seleccionar al menos un env&iacute;o");
	} else {
			confirm2("&iquest;Esta seguro que desea ir al pedido con los env&iacute;os seleccionados?","activa_y_redirecciona()");
	}
}
</script>
<script src="{{ asset('js/envios.js') }}"></script>
<style>
#page-wrapper{
    margin: 0 auto;
    width: 90%;


}


</style>


<div class="envio-masivo">
    <div class="row">
                <div >
                    <h1 class="page-header"><!--span class="fa fa-table fa-fw" style="float:left;font-size:2em;vertical-align:middle;color:#aaa;margin-top:-7px"></span-->Mis envíos masivos cargados</h1>
                </div>
    </div>
    <!-- Bootstrap Boilerplate... -->
    <div class="row">
         <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        Envios masivos actuales
                    </div>
                    <div class="panel-body">
                        <div class="table-responsive divEnvios">
						<?php echo $tabla_envios; ?> {{-- aquí carga la tabla con sus botones de administración --}}
						</div>
						<div class="text-left botonesSeleccion col-lg-6" >
							<button class="btn btn-success" onclick="activarSel();" style="padding-top:10px;" ><i class="fa fa-btn fa fa-cube"></i>&nbsp;Ir a los env&iacute;os</button>
						</div>
						<div class="text-right botonesSeleccion col-lg-6" >
							<button class="btn btn-danger" onclick="borrarSel();" ><i class="fa fa-btn fa-trash"></i>&nbsp;Borrar seleccionados</button>&nbsp;
							<button class="btn btn-success" onclick="archivarSel();" ><i class="fa fa-btn fa fa-cloud-upload"></i>&nbsp;Guardar seleccionados</button>
						</div>
						<input type="hidden" id="cant_envios" value="<?php echo $cant_envios; ?>" />
                    </div>
                </div>	
        </div>
        <div class="col-lg-12 text-center">
			<button class="btn btn-success" id="btnGoBack" onclick="goto('{{ url('/') }}/{{ $goback }}');">
				<!--i class='fa fa-tachometer fa-tachometer'></i><i class='fa fa-angle-left fa-fw'></i-->{{ $gobacktxt }}</a>
			</button><br/><br/>
        </div>
    </div>
 </div>
<form id="form_ir_pedido" action="{{ url('envio/') }}" method="GET">
	{{ csrf_field() }}
	{{ method_field('PEDIDO') }}
</form>	
 <?php echo $modals; ?>
@endsection
