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

	
	function getEstadoPedidos(pag){
		loading();
		var poststr = '_token = <?php echo csrf_token() ?>';
		
		$(".div_consulta").html('');
			
		var id = $("#id_pedido").val();
		if ( id != ""){
			poststr += ' &id_pedido='+id;
		} 
	
		var estado = $("#estado").val();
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

		var tipo_pago = $("#tipo_pago").val().join(","); 	// add line kb-151
		if ( tipo_pago != ""){ 								// add line kb-151
			poststr += ' &tipo_pago='+tipo_pago;		 	// add line kb-151
		}													// add line kb-151
		
		var tipo_prod = $("#tipo_prod").val();
		if(tipo_prod!=""){
			poststr += ' &tipo_prod='+tipo_prod;
		}

		if(pag){
			poststr += ' &pagina='+pag;
		}
		var ecommers = $("#ecommers").val();
		if(ecommers!=1){
			if(ecommers!=2){
				poststr += ' &ecommers=TIENDANUBE';
			}else{
				poststr += ' &ecommers=NULL';
			}
		}
		
		var tn = $("#tn").val();
		if(tn!=""){
			poststr += ' &tn='+tn;
		}
		
		$(".dvConsultaPedidos").html("");
		
		var url= "{{ url('/') }}";
		window.jQuery.ajax({
			type: "POST",
			url: url + '/admin/envios/consulta_result',
			data: poststr,
			dataType: 'text',
			success: function(result){
				
				$(".dvConsultaPedidos").html(result);
				setInputExportarXLS();	// add line kb-151		
				unloading();
			},
			error: function(XMLHttpRequest, textStatus, errorThrown){
				on_error_session(XMLHttpRequest, textStatus, errorThrown);
			}
		});
		
	}
	function mostrarProducto(val){
		if(val==2){
			$("#tipo_producto").show();
		}else{
			$("#tipo_producto").hide();
		}
	}
	
	function seteoInicial(){
	
		$("#id_pedido").val('');
		let date = new Date();
		let day = date.getDate();
		let month = date.getMonth();
		let year = date.getFullYear();
		const months =['01','02','03','04','05','06','07','08','09','10','11','12'];
		if (months[month]==1) {
			$("#fdesde").val(`${day}/${months[11]}/${year-1}`);
			
		}else{
			$("#fdesde").val(`${day}/${months[month]}/${year}`);
		}
		
		$("#fhasta").val(`${day}/${months[month]}/${year}`);
		//getEstadoPedidos();
	}
	
	function clean(){
		$("#id_pedido").val('');
		$("#estado").val('');
		$("#nro_cliente").val('');
		$("#fdesde").val('');
		$("#fhasta").val('');	
		$("#tipo_pago").val('');
		$("#ecommers").val('');
		$("#tn").val('');
		$("#tipo_producto").val('');
		$("#tipo_producto").hide();// add line kb-151
	}
	
	jQuery(document).ready(function(){
		$("#tipo_producto").hide();
		$.ajaxSetup({
			headers: {'X-CSRF-TOKEN': '<?php echo csrf_token() ?>'}
		});
		
		$( "#buscar" ).click(function() {
			getEstadoPedidos();
		});
	
		seteoInicial();
		
    });
	
</script>
<div class="envio minHContainer" >
    <div class="row" >
		<div>
			<h1 class="page-header">Detalle de productos facturados</h1> <!-- kb-151 change title, se quito enviados fact.. -->
		</div>
    </div>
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
											<label for="task" class="col-sm-2 control-label">TN</label>
											<div class="col-sm-6">
												<input type="text" maxlength="100" name="tn" id="tn" class="form-control">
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
										<div class="form-group"> <!-- add kb-151 -->
											<label class="col-sm-2 control-label">Tipo Pago</label>
											<div class="col-sm-6">
												<select multiple class="form-control" id="tipo_pago">						
													<option value="" selected>Todos</option>
													@foreach ($tipos_de_pago as $tipo_pago) 
														<option value="{{ $tipo_pago->id }}">{{ $tipo_pago->nombre }}</option>
													@endforeach
												</select>
												<small class="help-text">Mantener pulsada la tecla control para seleccionar mas de uno.</small>
											</div>							
										</div>
										<div class="form-group"> <!-- add kb-151 -->
											<label class="col-sm-2 control-label">Integración</label>
											<div class="col-sm-6">
												<select class="form-control" id="ecommers" onChange="mostrarProducto(this.value)">						
													<option value="1" selected>Todos</option>
													<option value="2">MiCorreo</option>
													<option value="3">Tienda Nube</option>
												</select>
											</div>							
										</div>
										<div class="form-group" id="tipo_producto"> <!-- add kb-151 -->
											<label class="col-sm-2 control-label">Tipo Producto</label>
											<div class="col-sm-6">
												<select class="form-control" id="tipo_prod">						
													<option value="" selected>Todos</option>
													<option value="1">Oficios</option>
													<option value="2">Envios</option>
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
										<div class="col-xs-12 dvConsultaPedidos" style="overflow-y: hidden;overflow-x: auto;">									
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
	function getReporteFacturacionExportarXLS(formN) {			
		if ( formN == 1 ) $("#form_export_excel_top").submit();
		if ( formN == 2 ) $("#form_export_excel").submit();		
	}

	function setInputExportarXLS() {
		
		var token 		= '<?php echo csrf_token() ?>';
		var id 			= $("#id_pedido").val();
		var estado 		= $("#estado").val();
		var nro_cliente = $("#nro_cliente").val();
		var fdesde 		= $("#fdesde").val();
		var fhasta 		= $("#fhasta").val();
		var tipo_pago 	= $("#tipo_pago").val().join(",");
		var tipo_prod 	= $("#tipo_prod").val();
		var ecommers 	= $("#ecommers").val();
		if(ecommers!=1){
			if(ecommers!=2){
				ecommers = 'TIENDANUBE';
			}else{
				ecommers = 'NULL';
			}
		}else{
			ecommers = '';
		}
		var tn = $("#tn").val();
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
		$("#export_filter_tipo_pago").val(tipo_pago);
		$("#export_filter_tipo_pago_top").val(tipo_pago);
		$("#export_filter_tipo_prod").val(tipo_prod);
		$("#export_filter_tipo_prod_top").val(tipo_prod);
		$("#export_filter_ecommers").val(ecommers);
		$("#export_filter_ecommers_top").val(ecommers);
		$("#export_filter_tn").val(tn);
		$("#export_filter_tn_top").val(tn);
	}
</script>
<?php /* end add script kb-149 */ ?>
@endsection