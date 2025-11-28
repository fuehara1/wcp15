@extends('layouts.app_correo')
@section('content')
<style>.dvsep{height:40px;}.dvsep20{height:20px;}.control-label{text-align:right;}.hReq{font-weight:bold;color:red !important;}
#fdesde{max-width:110px;background-color:white;}
#fhasta{max-width:110px;background-color:white;}
.sidebar-nav{display:none;}
#page-wrapper{margin-left:0px !important;}
</style>
<script src="{{ asset('js/envios.js') }}"></script>
<script src="{{ asset('js/pager.js') }}"></script>
<script>
var	pag = "0";
var	sortc = "FECHA_CREACION";
var	sortr = "1";
function resetOrders(){
	pag = "0";
	sortc = "FECHA_CREACION";
	sortr = "1";
}
var templateurl = "listadoarchivados";
var eltoken = "<?php echo csrf_token() ?>";
var laurl= "{{ url('/') }}";
function consultar(_pag,_sortc,_sortr){
	loading();
	if (_pag == undefined){
		resetOrders();
	}else 	{
			pag = _pag;
			sortc = _sortc;
			sortr = _sortr;
			}
	var poststr = '_token = <?php echo csrf_token() ?>';
	var filtros = "";
	filtros += "&pag=" + pag;
	filtros += "&sortc=" + sortc;
	filtros += "&sortr=" + sortr;
	poststr += filtros;
	
	var url= "{{ url('/') }}";
	window.jQuery.ajax({
	type: "POST",
	url: url + '/qlistadoget_archivados',
	data: poststr,
	dataType: 'text',
	success: function(result){
		unloading();
		var mensaje = "";
		if (result == undefined)
			mensaje = "Hubo un error, intentelo nuevamente.";
		else
			mensaje = result;
			$("#contenedor_tabla").html(mensaje);
	},
	error: function(XMLHttpRequest, textStatus, errorThrown){
		unloading();
		on_error_session(XMLHttpRequest, textStatus, errorThrown);
	},
	dataFilter: function (data, type) { return data; }
	});
}
jQuery(document).ready(function(){
	$.ajaxSetup({    
	headers: {'X-CSRF-TOKEN': '<?php echo csrf_token() ?>'}
	});
	consultar();
});
function reload(){
	$("#pag").val("0");
	goPage(0);
}
function activarSel(){
	if (obtenerIds() == ""){
		alert2("Debe seleccionar al menos un env&iacute;o");
	} else {
			activa();
	}
}
</script>
<div class="envio">
    <div class="row">
		<div >
			<h1 class="page-header"><!--span class="fa fa-cloud-upload fa-fw" style="font-size:2em;vertical-align:middle;color:#aaa"></span--><?php echo $titulo; ?></h1>
		</div>
    </div>
    <!-- Bootstrap Boilerplate... -->
    <div class="row">
         <div class="col-lg-12">
            <!-- Current Envios -->
			<div class="panel panel-default">
				<div class="panel-heading">
					Env&iacute;os del usuario
				</div>
				<div class="panel-body">
					<div class="table-responsive" id="contenedor_tabla" >
					</div>
					<div class="text-right botonesSeleccion" >
						<button class="btn btn-success" onclick="activarSel();" ><i class="fa fa-btn fa-mail-forward"></i>&nbsp;Activar seleccionados</button>
						<button class="btn btn-danger" onclick="borrarSel();" ><i class="fa fa-btn fa-trash"></i>&nbsp;Borrar seleccionados</button>&nbsp;
					</div>
				</div>
			</div>
        </div>
        <div class="col-lg-12 text-center">
			<button class="btn btn-success" id="btnGoBack" onclick="goto('{{ url('/') }}/{{ $goback }}');">
				<i class='fa fa-tachometer fa-tachometer'></i><i class='fa fa-angle-left fa-fw'></i>{{ $gobacktxt }}</a>
			</button><br/><br/>
        </div>
    </div>
 </div>
<?php echo $modals; ?>
@endsection


    
