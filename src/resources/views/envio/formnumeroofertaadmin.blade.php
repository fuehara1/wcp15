@extends('layouts.app_correo')
@section('content')
<script src="{{ asset('js/datelang_bootstrap.js') }}"></script>

<script>
	var jsondatos = new Array();
	var modelGrid = '\
		<td class="table-text-button">\
			<div>\
				<div class="col-sm-2 text-right">\
					[{%tn%}]\
				</div>\
				<div class="col-sm-2 text-right">\
					[%nroPosicion%]\
				</div>\
				<div class="col-sm-2 text-right">\
					$ [%precioTotal%]\
				</div>\
			</div>\
		</td>';

	function limpiar(){
		$('#nro_oferta').val("");
	}

	function consultar(porden){
		if ( $('#nro_oferta').val() == "" )  {
			alert2('Debe ingresar Nro Oferta');
			return false;
		}

		loading();
		var poststr = '_token = ' + eltoken;
		var filtros = "";
		filtros += "&nro_oferta=" + $('#nro_oferta').val();		
		poststr += filtros;
		window.jQuery.ajax({
			type: "POST",
			url: laurl + '/admin/qlistadoget_numeroOferta',
			data: poststr,
			dataType: 'json',
			success: function(result) {
				unloading();
				$("#contenedor_tabla").hide();
				$("#contenedor_tabla_error").hide();
				if (result == undefined){
					$("#contenedor_tabla_error").html("Hubo un error, intentelo nuevamente.");
					$("#contenedor_tabla_error").show();
				} else {
					if (result.error != undefined){
						$("#contenedor_tabla_error").html(result.msg);
						$("#contenedor_tabla_error").show();
					} else 	{
						$("#contenedor_tabla").show();
						jsondatos = result;
						if (porden == undefined){
							$(".thCab").attr("order","");
							document.getElementById("thtn").setAttribute("order","ASC");
							fsortTable('tn'); 
						} else {
							$(".thCab").attr("order","");
							document.getElementById("th"+porden).setAttribute("order","ASC");
							fsortTable(porden);
						}
					}
				}
			},
			error: function(XMLHttpRequest, textStatus, errorThrown) {
				unloading();
				on_error_session(XMLHttpRequest, textStatus, errorThrown);
			},
			dataFilter: function (data, type) { return data; }
		});
	}
	jQuery(document).ready(function(){
		$.ajaxSetup({    
		headers: {'X-CSRF-TOKEN': eltoken}
		});
		limpiar();
	});

</script>
<script src="{{ asset('js/grid/grid_nro_oferta.js') }}"></script>
<link rel="stylesheet" href="{{ asset('css/saldo/comprobantes.css') }}" type="text/css" media="all" />
<script>
var eltoken = "<?php echo csrf_token() ?>";
var laurl= "{{ url('/') }}";
</script>
<div class="envio">
    <div class="row">
		<div>
			<h1 class="page-header">Números de Ofertas</h1>
		</div>
    </div>

    <div class="row">
         <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-body">
					<div class="form-group">
						<div class="col-sm-10">
							Filtros de ofertas
						</div>
					</div>
					<div class="row row-div dvsep" id="row_1"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
					<div id="inputsFiltrosTxt" ></div>
					<div id="inputsFiltros" >
						<div class="form-group">
							<label class="col-sm-1 control-label">Nro Oferta</label>   
							<div class="col-sm-2">
								<input type="text" name="nro_oferta" id="nro_oferta" class="form-control" maxlength="50" style="width:111px;" />
							</div>
						</div>
						<br/><br/>	<br/>							
						<div class="form-group">
							<div class="col-sm-4">
								<button class="btn btn-success" id="btnConsulta" onclick="consultar();" style="margin-bottom:5px;min-width:205px;">Consultar</button>
								<button class="btn btn-success" id="btnLimpia" onclick="limpiar();" style="margin-bottom:5px;min-width:205px;" >&nbsp;Limpiar b&uacute;squeda</button>
							</div>
						</div>
					</div>
					<div class="row row-div dvsep" id="row_2"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
					<div class="row row-div dvsep" id="row_2"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
					<div class="form-group text-left">
						<div class="col-sm-12">
							<div class="table-responsive" id="contenedor_tabla_error" style="display:none;" ></div>
							<div class="table-responsive" id="contenedor_tabla" >
								<table class="table table-striped envio-table" >
									<thead> 
										<th>
											<div class="col-sm-2 text-right thHeaderGrid thCab" id="thtn" onclick="fsortTable('tn');" order="" >
												TN 
												<i class="fa fa-arrow-down fa-fw arrows_grilla" id="tn_ArrowDown" style="display:none;" ></i>
												<i class="fa fa-arrow-up fa-fw arrows_grilla" id="tn_ArrowUp" style="display:none;" ></i>
											</div>
											<div class="col-sm-2 text-right thHeaderGrid thCab" id="thnroPosicion" onclick="fsortTable('nroPosicion');" order="" >
												Número de Posición
												<i class="fa fa-arrow-down fa-fw arrows_grilla" id="nroPosicion_ArrowDown" style="display:none;" ></i>
												<i class="fa fa-arrow-up fa-fw arrows_grilla" id="nroPosicion_ArrowUp" style="display:none;" ></i>
											</div>
											<div class="col-sm-2 text-right thHeaderGrid thCab" id="thprecioTotal" onclick="fsortTable('precioTotal');" order="" >
												Precio Total
												<i class="fa fa-arrow-down fa-fw arrows_grilla" id="precioTotal_ArrowDown" style="display:none;" ></i>
												<i class="fa fa-arrow-up fa-fw arrows_grilla" id="precioTotal_ArrowUp" style="display:none;" ></i>
											</div>
										</th>
									</thead>
									<tbody id="tableBody" ></tbody>
								</table>	
							</div>
						</div>
					</div>
				</div>
			</div>
        </div>
        <div class="col-lg-12 text-center">
			<button class="btn btn-success" id="btnGoBack" onclick="goto('{{ url('/') }}/dashboard');">
				Volver
			</button><br/><br/>
        </div>
    </div>
</div>
<?php echo $modals; ?>
@endsection
