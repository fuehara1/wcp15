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

	
	function getEstadoPagos(pag){
		var poststr = '_token = <?php echo csrf_token() ?>';
	
		$(".div_consulta").html('');
		$("#error-msg").fadeOut();
			
		var id = $("#id_pedido").val();
		if ( id != ""){
			poststr += ' &id_pedido='+id;
		} 
	
		var estado = $("#estado").val();
		// if (estado === "") {
		// 	$("#error-msg").text("Seleccione un estado.").show();
		// 	setTimeout(function() {
		// 		$("#error-msg").fadeOut();
		// 	}, 3000);
        // return;
    	// }
		if ( estado != ""){
			poststr += ' &estado='+estado;
		} 
		
		var nro_cliente = $("#nro_cliente").val();
		if ( nro_cliente != ""){
			poststr += ' &nro_cliente='+nro_cliente;
		} 
		
		var fdesde = $("#fdesde").val();
		if ( fdesde != ""){
			poststr += ' &fdesde='+fdesde;
		} 
		
		var fhasta = $("#fhasta").val();
		if ( fhasta != ""){
			poststr += ' &fhasta='+fhasta;
		} 
		
		if(pag){
			poststr += ' &pagina='+pag;
		}
		
		$(".dvConsultaPagos").html("");
		$(".dvConsultaPagos").show();
		
		var url= "{{ url('/') }}";
		window.jQuery.ajax({
			type: "POST",
			url: url + '/admin/mercadopago/consulta_result',
			data: poststr,
			dataType: 'text',
			success: function(result){

				$(".dvConsultaPagos").html(result);
			},
			error: function(XMLHttpRequest, textStatus, errorThrown){
				on_error_session(XMLHttpRequest, textStatus, errorThrown);
			}
		});
		
	}
	
	
	function listar_envios(id_pedido){
			
			$(".div_consulta").html('');
			
			var id_pedido = id_pedido;
			var poststr = '_token = <?php echo csrf_token() ?>';
			poststr += '&id_pedido=' + id_pedido;
			var url= "{{ url('/') }}";
			
			window.jQuery.ajax({
				type: "POST",
				url: url + '/admin/mercadopago/consulta_envios_result',
				data: poststr,
				dataType: 'text',
				success: function(result){

					$(".dvConsultaEnvios_"+id_pedido).html(result);
				},
				error: function(XMLHttpRequest, textStatus, errorThrown){
					on_error_session(XMLHttpRequest, textStatus, errorThrown);
				}
			});
	}
	
	function seteoInicial(){
		$("#id_pedido").val('');
		$("#estado").val('');
		$("#nro_cliente").val('');
		$("#fdesde").val('');
		$("#fhasta").val('');
		getEstadoPagos();
	}
	
	function clean(){
		$("#id_pedido").val('');
		$("#estado").val('');
	    $("#nro_cliente").val('');
		$("#fdesde").val('');
		$("#fhasta").val('');
		$(".dvConsultaPagos").html('');
		$(".dvConsultaPagos").hide();	
	}
	
	jQuery(document).ready(function(){
		$.ajaxSetup({
			headers: {'X-CSRF-TOKEN': '<?php echo csrf_token() ?>'}
		});
		
		$( "#buscar" ).click(function() {
			getEstadoPagos();
		});
	
		seteoInicial();
    });
	
</script>
<div class="envio minHContainer" >
    <div class="row" >
		<div>
			<h1 class="page-header">Estado de Pagos</h1>
		</div>
    </div>
	{{-- <div id="error-msg" class="alert alert-danger" style="display:none;"></div> --}}
	<div class="panel panel-default" >        
		<div class="panel-body">
			<!-- Display Validation Errors -->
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
			
			<!-- Nav tabs -->
			<div class="col-xs-12">
				<!-- Nav tabs -->
				<div id="exTab1" >	
						<ul class="nav nav-tabs nav-pills">
							<li class="lipanel1 active nav-item col-xs-4 nav_usuario"><a data-toggle="tab" href="#panel1" role="tab"><i class=" fa-fw"></i>Consulta</a></li>						 
						</ul>	
				</div>
				<!-- Tab panels -->
				<div class="tab-content clearfix">     
					<div class="row">
						<div class="tab-content">
								
							<!--Panel 2-->
							<div id="panel1" class="tab-pane fade in active" role="tabpanel">		
									<!-- New Task Form -->
									<div  class="form-horizontal">
							
										<!-- WS Name -->
										<div class="form-group">
											<label for="task" class="col-sm-2 control-label">id Pedido</label>
											<div class="col-sm-2">
												<input type="text" maxlength="50" name="id_pedido" id="id_pedido" class="form-control">
											</div>				

											<label for="task" class="col-sm-2 control-label">Nro Cliente</label>
											<div class="col-sm-2">
												<input type="text" maxlength="50" name="nro_cliente" id="nro_cliente" class="form-control">
											</div>				
										</div>
										<div class="form-group">											
											<label class="col-sm-2 control-label">Fecha desde</label>   
											<div class="col-sm-2">
												<input type="text" name="fdesde" id="fdesde" class="form-control" value="" data-date-end-date="0d"  maxlength="10" readonly />
											</div>
											<label class="col-sm-2 control-label">Fecha hasta</label>   
											<div class="col-sm-2">
												<input type="text" name="fhasta" id="fhasta" class="form-control" value="" data-date-end-date="0d" maxlength="10" readonly />
											</div>										
										</div>
										<div class="form-group">
											<label for="task" class="col-sm-2 control-label">Estado</label>
											<div class="col-sm-4">
											<select class="form-control" name="estado" id="estado" class="form-control" required >
												<option value="" selected="selected">Seleccionar ...</option>
												@foreach ($estados as $estado)
												<option value="{{ $estado->id }}">{{ $estado->descripcion }}</option>
												@endforeach
												<option value="4">Revisar SAP</option> <!-- kb-152 -->
											</select>
											</div>														
										</div>
										
										<!-- Add Task Button -->
										<div class="form-group">
											<div class="col-sm-offset-6 col-sm-6">
											<input type="submit" onclick class="btn btn-default"  value="Buscar" id="buscar" >
												
											
											&nbsp;&nbsp;
											<button type="button" class="btn btn-default" onclick="clean();" >
												<i class="btnClean"></i><span class='spBotonLabelClean'> Limpiar</span>
											</button>
											</div>
										</div>
									</div>
									
									<div class="color">
										<div class="col-xs-12 dvConsultaPagos">									
										</div>
									<!-- FIN DESTINO -->
									</div>
							</div>
							<!--/.Panel 2-->
						</div>  
					</div>							
                </div>	
			</div>
		</div>
	</div>
</div>	
<?php /* add script kb-149 */ ?>
<script>
	function getEstadoPagosExport(formN) {
		var token 	= '<?php echo csrf_token() ?>';
		var id 			= $("#id_pedido").val();
		var estado 		= $("#estado").val();
		var nro_cliente = $("#nro_cliente").val();
		var fdesde 		= $("#fdesde").val();
		var fhasta 		= $("#fhasta").val();
		$("#export_filter_token").val(token);
		$("#export_filter_token_top").val(token);		
		$("#export_filter_id_pedido").val(id);
		$("#export_filter_id_pedido_top").val(id);		
		$("#export_filter_estado").val(estado);
		$("#export_filter_estado_top").val(estado);		
		$("#export_filter_nro_cliente").val(nro_cliente);
		$("#export_filter_nro_cliente_top").val(nro_cliente);		
		$("#export_filter_fdesde").val(fdesde);
		$("#export_filter_fdesde_top").val(fdesde);		
		$("#export_filter_fhasta").val(fhasta);
		$("#export_filter_fhasta_top").val(fhasta);		
		$("#export_filter_pagina").val(1);		
		$("#export_filter_pagina_top").val(1);
		if ( formN == 1 ) $("#form_export_excel_top").submit();
		if ( formN == 2 ) $("#form_export_excel").submit();		
	}
</script>
<?php /* end add script kb-149 */ ?>
@endsection