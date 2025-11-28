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

	
	function loadMovimientos(){
		var poststr = '_token = <?php echo csrf_token() ?>';
		
		$(".div_consulta").html('');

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
		
		$(".dvConsultaPedidos").html("");
		
		var url= "{{ url('/') }}";
		window.jQuery.ajax({
			type: "POST",
			url: url + '/admin/pedidos/movimientos_result',
			data: poststr,
			dataType: 'text',
			success: function(result){
				$(".dvConsultaPedidos").html(result);
				setInputExportarXLS();
			},
			error: function(XMLHttpRequest, textStatus, errorThrown){
				on_error_session(XMLHttpRequest, textStatus, errorThrown);
			}
		});
		
	}

	function seteoInicial() { 
		$("#fdesde").val('01/09/2018'); // kb-161 - comment-1 - change fecha default de mes 11 a 09.
		$("#fhasta").val(getFechaActual());	
	}

	function clean(){
		$("#nro_cliente").val('');
		$("#fdesde").val('01/09/2018'); // kb-161 - comment-1 - change fecha default de mes 11 a 09.
		$("#fhasta").val(getFechaActual());	
	}
	
	jQuery(document).ready(function(){
		$.ajaxSetup({headers: {'X-CSRF-TOKEN': '<?php echo csrf_token() ?>'}});
		$( "#buscar" ).click(function() {loadMovimientos();});
		seteoInicial();
    });
	
	function getFechaActual() {
		var fecha = new Date(); 
		var mes = fecha.getMonth()+1;
		var dia = fecha.getDate();
		var ano = fecha.getFullYear();
		dia = (dia<10) ? '0'+dia : dia;
		mes = (mes<10) ? '0'+mes : mes;
		return dia + "/" + mes + "/" + ano;
	}
	
</script>
<div class="envio minHContainer" >
    <div class="row" >
		<div>
			<h1 class="page-header">Reporte Movimientos</h1>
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
										<div class="col-xs-12 dvConsultaPedidos">									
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
<script> 
	function getReporteFacturacionExportarXLS(formN) {			
		if ( formN == 1 ) $("#form_export_excel_top").submit();
		if ( formN == 2 ) $("#form_export_excel").submit();		
	}

	function setInputExportarXLS() {
		var token 		= '<?php echo csrf_token() ?>';
		var nro_cliente = $("#nro_cliente").val();
		var fdesde 		= $("#fdesde").val();
		var fhasta 		= $("#fhasta").val();
		$("#export_filter_token").val(token);
		$("#export_filter_token_top").val(token);		
		$("#export_filter_nro_cliente").val(nro_cliente);
		$("#export_filter_nro_cliente_top").val(nro_cliente);		
		$("#export_filter_fdesde").val(fdesde);
		$("#export_filter_fdesde_top").val(fdesde);		
		$("#export_filter_fhasta").val(fhasta);
		$("#export_filter_fhasta_top").val(fhasta);
	}
</script>
@endsection