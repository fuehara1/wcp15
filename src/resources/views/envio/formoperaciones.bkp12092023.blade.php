@extends('layouts.app_correo')
@section('content')
<script src="{{ asset('js/envios.js') }}?v={{ filemtime(public_path('js/envios.js')) }}"></script>
<script src="{{ asset('js/pager.js') }}?v={{ filemtime(public_path('js/pager.js')) }}"></script>
<script src="{{ asset('js/datelang_bootstrap.js') }}?v={{ filemtime(public_path('js/datelang_bootstrap.js')) }}"></script>
<script src="{{ asset('js/envios/operaciones.js') }}?v={{ filemtime(public_path('js/envios/operaciones.js')) }}"></script>
<script src="js/envios/cookies.js"></script>
<link rel="stylesheet" href="{{ asset('css/envios/operaciones.css') }}?v={{ filemtime(public_path('css/envios/operaciones.css')) }}" type="text/css" media="all" />
<link rel="stylesheet" href="{{ asset('css/alineacion.css') }}?v={{ filemtime(public_path('css/alineacion.css')) }}" type="text/css" media="all" />
<script>
var dashenviostokn = '<?php echo csrf_token() ?>';
var dashurl= "{{ url('/') }}";
var	pag = "0";
var	sortc = "FECHA_CREACION";
var	sortr = "1";
var templateurl = "listadooperaciones";
var eltoken = "<?php echo csrf_token() ?>";
var laurl= "{{ url('/') }}";

function cancelar_pickup(id_pedido, cliente, numero_oferta, fechaProximoPickup, materialSAPPickUp){
	//console.log("cancelar_pickup", id_pedido, cliente, numero_oferta, fechaProximoPickup, materialSAPPickUp);
	confirm2("&iquest;Est&aacute;s seguro que dese&aacute;s cancelar el pickup?","cancelar_pickup2('" + id_pedido + "','" + cliente + "','" + numero_oferta + "','" + fechaProximoPickup + "','" + materialSAPPickUp + "');");
}

function cancelar_pickup2(id_pedido, cliente, numero_oferta, fechaProximoPickup, materialSAPPickUp){
	// var poststr = '_token=' + eltoken;
	// if (elid != undefined)
	// 	poststr += '&ids=' + elid;
	// else
	// 	poststr += '&ids=' + obtenerIds();

	var data = {
      id_pedido:id_pedido,
      cliente: cliente, 
      numero_oferta: numero_oferta, 
      fechaProximoPickup: fechaProximoPickup, 
      materialSAPPickUp: materialSAPPickUp,
      _token:eltoken
    };
	
	loading();
	//console.log(id_pedido, cliente, numero_oferta, fechaProximoPickup, materialSAPPickUp);
	//return;

	//console.log(data);
	//return;

	window.jQuery.ajax({
	type: "POST",
	url: laurl + '/cancelar_pickup',
	data: data,
	dataType: 'json',
	success: function(result){
		unloading();
		//console.log("success: ", result, result.error, result.msg, result == undefined, result.msg == undefined);
		var mensaje = "";
		if (result == undefined || result.msg == undefined)
			mensaje = "Hubo un error, intentalo nuevamente.";
		else
			mensaje = result.msg;
		
		if (result.error == 1){
			alert2(mensaje);
		} else	{
				alert2(mensaje,"location.reload();");
				console.log('aca recargar');
				}
	},
	error: function(XMLHttpRequest, textStatus, errorThrown){
		unloading();
		on_error_session(XMLHttpRequest, textStatus, errorThrown);
	},
	dataFilter: function (data, type) { return data; }
	});	
}

$( document ).ready(function() {

	rotulo_visible = "{{ $popup_cambio_rotulo_visible }}";
	x = getCookie('nueva_func');
	
	//console.log(x);
    if (rotulo_visible == 'SI' && !x )  {
			alert2('\
				<h3 align="center"><b>¡Nueva Funcionalidad!</b></h3><br>\
				<p style="font-size: 12px">Ahora podés elegir imprimir tus rótulos de forma masiva o individual.El listado permite visualizar hasta 60 envíos por\
		           página. Podés “Seleccionar todos” o marcar sólo los que necesites. Por último, presioná el botón “Generar Rótulos” y\
					obtené un único archivo para imprimir.\
					¡Más comodidad, menos pasos!</p>\
					<div >\
						<input type="checkbox" id="entendido" name="entendido">\
						<label for="entendido"></label>\
						<p class="alineacion">No volver a mostrar </p>\
					</div>\
				', 'fxaceptar(\'nueva_func\')');
			return false;
		}
});

</script>
<div class="envio">
    <div class="row">
		<div style="padding-left:10px;">
			<h1 class="page-header"><!--span class="glyphicon glyphicon-briefcase fa-fw" style="font-size:2em;vertical-align:middle;color:#aaa"></span--><?php echo $titulo; ?></h1>
		</div>
    </div>
	<div class="panel panel-default">                        
		<div class="panel-body ">		
				<div class="form-group">
					<div class="col-sm-12">
						Filtros de la consulta
					</div>
				</div>
				<div class="row row-div dvsep" id="row_1"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<div id="inputsFiltrosTxt" ></div>
				<div id="inputsFiltros" >
					<div class="form-group row margin-grupo-campos ">
						<label class="col-sm-1 control-label">TN</label>   
						<div class="col-sm-2">
							<input type="text" name="tn" id="tn" class="form-control" value="" maxlength="30" />
						</div>
						<label class="col-sm-1 control-label">Destinatario</label>   
						<div class="col-sm-2">
							<input type="text" name="destino_nombre" id="destino_nombre" class="form-control" value="" maxlength="40" />
						</div>
					<!--/div>
					<div class="form-group row"-->
						<label class="col-sm-1 control-label">Fecha desde</label>   
						<div class="col-sm-2">
							<input type="text" name="fdesde" id="fdesde" class="form-control" value="" data-date-end-date="0d"  maxlength="10" readonly />
						</div>
						<label class="col-sm-1 control-label">Fecha hasta</label>   
						<div class="col-sm-2">
							<input type="text" name="fhasta" id="fhasta" class="form-control" value="" data-date-end-date="0d" maxlength="10" readonly />
						</div>
					</div>
					<!--div class="row row-div dvsep" id="row_2"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div-->
					<div class="form-group row margin-grupo-campos ">
						<label class="col-sm-1 control-label">Provincia de origen</label>   
						<div class="col-sm-2" >
							 <select class="form-control" name="origen_provincia" id="envio-origen-provincia"  class="form-control" required>
								<option value="" >Todas...</option>
								@foreach ($provincias as $provincia)
									<option value="{{ $provincia['codigo'] }}"  >{{ $provincia['nombre'] }}</option>
								@endforeach
							</select>
						</div>
						<label class="col-sm-1 control-label">Sucursal de origen</label>   
						<div class="col-sm-2">
							 <select class="form-control" name="origen_sucursal" id="envio-origen-sucursal" class="form-control">     
								<option value="" selected="selected">Seleccionar ...</option>
							 </select>
						</div>
						
					<!-- /div>
					<div class="row row-div dvsep" id="row_2"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
					<div class="form-group"-->
						<label class="col-sm-1 control-label">Provincia de destino</label>   
						<div class="col-sm-2" >
							 <select class="form-control" name="destino_provincia" id="envio-destino-provincia"  class="form-control" required>
								<option value="" >Todas...</option>
								@foreach ($provincias as $provincia)
									<option value="{{ $provincia['codigo'] }}"  >{{ $provincia['nombre'] }}</option>
								@endforeach
							</select>
						</div>
						<label class="col-sm-1 control-label">Sucursal de destino</label>   
						<div class="col-sm-2">
							 <select class="form-control" name="destino_sucursal" id="envio-destino-sucursal" class="form-control">     
								<option value="" selected="selected">Seleccionar ...</option>
							 </select>
						</div>
					</div>
					<div class="row row-div dvsep" id="row_2"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				</div>
				<div class="form-group">
					<div class="col-sm-12">
						<button style="float:right;" class="btn btn-success" id="btnConsulta" onclick="consultar(undefined,undefined,undefined,{{$dias_desde_a_mostrar_comprobantes}});" ><!--svg class="icono_svg" style="font-size:1.3em"><use xlink:href="#icono-buscar-paquete"></use></svg--> Consultar</button>
						<button style="float:right;margin-right:10px;" class="btn btn-success" id="btnLimpiarCampos" onclick="limpiar();" ><!--i class="fa fa-btn fa fa-caret-left"></i-->&nbsp;Limpiar filtro</button>
						<button style="float:right;" class="btn btn-success" id="btnLimpia" onclick="nuevabusqueda();" ><!--i class="fa fa-btn fa fa-caret-left"></i-->&nbsp;Nueva b&uacute;squeda</button>
					</div>
				</div>
		</div>
	</div>

	<div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                	<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                    Aviso Importante
                </div>
                <div class="panel-body">
					<div class="table-responsive">
						Si llegaras a encontrar dificultades para imprimir los rótulos de tus envíos, no te preocupes porque podés ir a <a href="{{route('envio')}}">"Nuevo envío"</a> y al final de la página tenés la opción de confirmar tus operaciones <b>(sin costo adicional)</b> para que puedas imprimir los rótulos sin inconvenientes!
					</div>
                </div>
            </div>
        </div>
    </div>

	
    <!-- Bootstrap Boilerplate... -->
    <div class="row">
        <div class="col-lg-12">
            <!-- Current Envios -->
            <div class="panel panel-default">
                {{-- <div class="panel-heading">
                   Env&iacute;os del usuario
                </div> --}}
                <div class="panel-body">
                  <div class="table-responsive" id="contenedor_tabla"></div>
                </div>
            </div>

            @include('envio.gestion.pickups')
        </div>
        <div class="col-lg-12 text-center">
			<button class="btn btn-success" id="btnGoBack" onclick="goto('{{ url('/') }}/{{ $goback }}');">
				<!--i class='fa fa-tachometer fa-tachometer'></i><i class='fa fa-angle-left fa-fw'></i-->{{ $gobacktxt }}</a>
			</button><br/><br/>
        </div>
    </div>
 </div>
<form id="formRotulo" target="_blank" method="post" action="{{ url('/') }}/getrotulo" >
{{ csrf_field() }}												
<input type="hidden" name="id" id="idRotulo" value="" />
</form>
<?php echo $modals; ?>
@include('chatbot')
@endsection


    
