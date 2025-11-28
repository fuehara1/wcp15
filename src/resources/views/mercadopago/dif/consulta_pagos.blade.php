@extends('layouts.app_correo')
@section('content')
<script src="{{ asset('js/datelang_bootstrap.js') }}"></script>	
<style>
	.hide{display:none;}
	.firstGroupSep{margin-top:20px;}
	.dvsep20{height:20px;}
	.form-group{margin-bottom:25px;}
	.dvSubUsers{ padding-top:10px; padding-bottom:10px; }
	#page-wrapper{margin: 0 auto;width: 90%;}

	.envio-table.detalle tr > th {
		background-color:#FFE166 !important;
	}
	.paginado > li{
		float:left; 
		padding-left:20px; 
		list-style-type:none;
	}
</style>
<script>
	var eltoken = "<?php echo csrf_token() ?>";
	var laurl= "{{ url('/') }}";
	var exportExcel = "0";
	
	function onClick_exportExcel() {
		var fecha = $("#fdesde").val();
		if ( fecha == "" ) {
			alert2("Fecha es obligatorio.");
			return false;
		}
		$("#export_filter_fecha").val(fecha);
		$("#export_filter_exportExcel").val("1");		
		document.getElementById("form_export_excel").submit();
		//exportExcel = "1";
		//getEstadoPagos();
	}
	
	function reqData() {
		var query		= "";
		var msg			= "";
		var error		= false;
		var fecha 		= $("#fdesde").val();
		query += ( fecha != "") ? '&fdesde=' + fecha : "";
		query += ( exportExcel == "0") ? '&exportExcel=0' : '&exportExcel=1';

		if ( fecha == "" ) {
			error = true;
			msg = "Fecha es obligatorio.";
		}
		return { 
			error: error, 
			msg: msg, 
			query: query
		};
	}

	function getEstadoPagos(obj){
		var html_data = "";
		var req		= reqData();
		var url		= "{{ url('/') }}";
		var path	= (exportExcel == "0") ? '/admin/mercadopago/dif/consulta_result' : '/admin/mercadopago/dif/consulta_result_export_excel';
		var pag		= (obj == undefined ) ? 1 : obj.value;
		var poststr	= '_token = <?php echo csrf_token() ?>';
		
		if ( req.error ) {
			exportExcel = "0";
			alert2(req.msg);
			return false;
		}
		poststr += req.query + '&pagina=' + pag;

		html_data = ( exportExcel == "1" ) ? $(".dvConsultaPagos").html() : "";		
		$(".div_consulta").html('');	
		$(".dvConsultaPagos").html("Cargando..");
		$("#buscar").attr("disabled","disabled");
		$("#btnLimpiar").attr("disabled","disabled");
		$("#btnExportar").attr("disabled","disabled");

		window.jQuery.ajax({
			type: "POST",
			url: url + path,
			data: poststr,
			dataType: 'text',
			success: function(result) {
				if ( exportExcel == "0" ) {
					$(".dvConsultaPagos").html(result);
				} else {
					$(".dvConsultaPagos").html(html_data);
				}
				exportExcel = "0";
				$("#buscar").removeAttr("disabled");
				$("#btnLimpiar").removeAttr("disabled");
				$("#btnExportar").removeAttr("disabled");
			},
			error: function(XMLHttpRequest, textStatus, errorThrown) {
				exportExcel = "0";
				on_error_session(XMLHttpRequest, textStatus, errorThrown);
			}
		});		
	}

	function seteoInicial(){
		$("#fdesde").val(getDate());
	}
	
	function clean(){
		$("#fdesde").val('');
	}
	
	jQuery(document).ready(function(){
		$.ajaxSetup({headers: {'X-CSRF-TOKEN': '<?php echo csrf_token() ?>'}});
		$( "#buscar" ).click(function() { getEstadoPagos();});
		seteoInicial();
    });
	
	function getDate() {
		var date=new Date();
		var yesterdayMs = date.getTime(); // - 1000*60*60*24*1; // Offset by one day;
		date.setTime( yesterdayMs );
		year 			= date.getFullYear(),
		month 			= (date.getMonth() + 1).toString(),
		formatedMonth 	= (month.length === 1) ? ("0" + month) : month,
		day 			= date.getDate().toString(),
		formatedDay 	= (day.length === 1) ? ("0" + day) : day,
		hour 			= date.getHours().toString(),
		formatedHour 	= (hour.length === 1) ? ("0" + hour) : hour,
		minute 			= date.getMinutes().toString(),
		formatedMinute 	= (minute.length === 1) ? ("0" + minute) : minute,
		second 			= date.getSeconds().toString(),
		formatedSecond 	= (second.length === 1) ? ("0" + second) : second;
	return formatedDay + "/" + formatedMonth + "/" + year; // + " " + formatedHour + ':' + formatedMinute + ':' + formatedSecond;
	};
	
	function onchange_fecha(obj){ // kb-168 - add fn
		var data = obj.value.split("/");
		var d = data[0];
		var m = data[1];		
		var a = data[2];		
		$("#msg_columnas").hide();
		if ( (a + "" + m + "" + d) < 20200917 ) {
			$("#msg_columnas").show();
		}
	}

</script>

<form style="display:none;" target="_blank" id="form_export_excel" method="POST" 
	action="{{ url('/admin/mercadopago/dif/consulta_result_export_excel') }}">
	<input type="hidden" id="export_filter_token" name="_token" />
	<input type="hidden" id="export_filter_fecha" name="fdesde" />
	<input type="hidden" id="export_filter_exportExcel" name="exportExcel" />	
</form>

<div class="envio minHContainer" >
	<div class="row" >
		<div>
			<h1 class="page-header">
				Diferencias MercadoPago <a href="#" class="btn btn-default" onclick="alert2('Reporte que obtiene información registrada en \'MercadoPago\', en base a la misma, chequeamos en \'Mi Correo\' si esta impactada, en caso de que no, se muestra un circulo rojo informando que en \'Mi Correo\' el pago no existe.');">?</a> <!-- <br/><br/>Ademas pulsando sobre el cirulo (rojo o gris) se muestra mas información detallada. -->
			</h1>
		</div>
    </div>
	<div class="panel panel-default" >        
		<div class="panel-body">
			@include('common.errors')			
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
			 @if (session('message'))
			<div class="message alert-success">
				{{ session('message') }}
			</div>
			@endif	
			<div class="col-xs-12">
				<div id="exTab1" >	
					<ul class="nav nav-tabs nav-pills">
						<li class="lipanel1 active nav-item col-xs-4 nav_usuario">
							<a data-toggle="tab" href="#panel1" role="tab">
								<i class="fa-fw"></i> Consulta
							</a>
						</li>						 
					</ul>	
				</div>
				<div class="tab-content clearfix">     
					<div class="row">
						<div class="tab-content">
							<div id="panel1" class="tab-pane fade in active" role="tabpanel">	
								<div  class="form-horizontal">
									<div class="form-group">											
										<label class="col-sm-2 control-label">Fecha<br/><small>(date_created)</small></label>   
										<div class="col-sm-2">
											<input type="text" onchange="onchange_fecha(this);" name="fdesde" id="fdesde" class="form-control" value="" data-date-end-date="0d"  maxlength="10" readonly />
											<small id="msg_columnas" style="display:none;">Columna SAP y MSG implementadas el 10/09/2020</small>
										</div>																		
									</div>	
									<div class="form-group">
										<div class="col-sm-offset-6 col-sm-6">
										<input type="submit" onclick class="btn btn-default"  value="Buscar" id="buscar" >
										<button id="btnExportar" type="button" class="btn btn-default" onclick="onClick_exportExcel();" >
											<span class='spBotonLabelClean'> Exportar</span>
										</button>										
										<button id="btnLimpiar" type="button" class="btn btn-default" onclick="clean();" >
											<i class="btnClean"></i><span class='spBotonLabelClean'> Limpiar</span>
										</button>
										</div>
									</div>
								</div>
								<div class="color"><div class="col-xs-12 dvConsultaPagos"></div></div>
							</div>
						</div>  
					</div>							
                </div>	
			</div>
		</div>
	</div>
</div>	
<div class="modal " id="myModalGenerico" role="dialog" data-backdrop="static">
	<div class="modal-dialog modal-sm">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">×</button>
				<h4 class="modal-title" id="mensajeModalTitleGen">Mensaje</h4>
			</div>
			<div class="modal-body" id="mensajeModalBodyGen"></div>
			<div class="modal-footer" id="mensajeModalFooterGen">
				<button type="button" class="btn btn-default" data-dismiss="modal">Aceptar</button>
			</div>
		</div>
    </div>
</div> 
<div class="modal" id="modalLoading" role="dialog" data-backdrop="static">
	<div class="modal-dialog modal-sm">
		<div class="modal-content">
			<div class="modal-header"><h4 class="modal-title" id="msgLoading">Cargando...</h4></div>
			<div class="modal-body" id="dvLoading"></div>
		</div>
    </div>
</div>
@endsection