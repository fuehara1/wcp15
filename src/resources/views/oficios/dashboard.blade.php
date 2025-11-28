<script src="{{ asset('js/datelang_bootstrap.js') }}"></script>	
<script src="{{ asset('js/envios.js') }}"></script>
<script src="{{ asset('js/grid/grid.js') }}"></script>
<script src="{{ asset('js/pager.js') }}"></script>
<script>
var dashenviostokn = '<?php echo csrf_token() ?>';
var pCantMaxDashBoard = '<?php echo $pCantMaxDashBoard; ?>';
var dashurl= "{{ url('/') }}";
var	pag = "0";
var	sortc = "FECHA_CREACION";
var	sortr = "1";
var templateurl = "dashboard";
var eltoken = "<?php echo csrf_token() ?>";
var laurl= "{{ url('/') }}";
//V201806041052
</script>
<script src="{{ asset('js/envios/dashboard.js') }}"></script>
<link rel="stylesheet" href="{{ asset('css/envios/dashboard.css') }}" type="text/css" media="all" />
<div class="envio"> 
	<div class="panel panel-default">           
		<div class="panel-heading">Filtros de búsqueda</div>
		<div class="panel-body ">
				<div style="" class="row row-div dvsep" id="row_1"><div class="col-lg-6" id="row_2_col_1"></div><div class="col-lg-6" id="row_2_col_2"></div></div>
				<div id="inputsFiltrosTxt" ></div>
				<div id="inputsFiltros" >
					<div class="form-group *col-sm-11 row margin-grupo-campos  " style=" ">
						<label class="col-sm-1 control-label">TN</label>   
						<div class="col-sm-2">
							<input type="text" name="tn" id="tn" class="form-control" value="" maxlength="30" />
						</div>
						<label class="col-sm-1 control-label">Destinatario</label>   
						<div class="col-sm-2">
							<input type="text" name="destino_nombre" id="destino_nombre" class="form-control" value="" maxlength="40" />
						</div>

						<label class="col-sm-1 control-label">Fecha desde</label>   
						<div class="col-sm-2">
							<input type="text" name="fdesde" id="fdesde" class="form-control" data-date-end-date="0d" value="" maxlength="10" readonly />
						</div>
						<label class="col-sm-1 control-label">Fecha hasta</label>   
						<div class="col-sm-2">
							<input type="text" name="fhasta" id="fhasta" class="form-control" data-date-end-date="0d" value="" maxlength="10" readonly />
						</div>
					</div>
					<div class="form-group  *col-sm-11 row margin-grupo-campos " style=" ">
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
				</div>
				<div class="form-group">
					<div class="col-sm-12" style="text-align:right !important;">
						<button class="btn btn-success" id="btnConsulta" onclick="consultar();" ><!--svg class="icono_svg" style="font-size:1.3em"><use xlink:href="#icono-buscar-paquete"></use></svg--> Consultar</button>
						<button class="btn btn-success" id="btnLimpiarCampos" onclick="limpiar();" ><!--i class="fa fa-btn fa fa-caret-left"></i-->&nbsp;Limpiar filtro</button>
						<button class="btn btn-success" id="btnLimpia" onclick="nuevabusqueda();" ><!--i class="fa fa-btn fa fa-caret-left"></i-->&nbsp;Nueva b&uacute;squeda</button>
					</div>
				</div>
		</div>
	</div>
    <!-- Bootstrap Boilerplate... -->
    <div class="row">
         <div class="col-lg-12">
            <!-- Current Envios -->
                <div class="panel panel-default">
                    <div class="panel-heading">
					<!-- Vista r&aacute;pida de tus &uacute;ltimos <?php echo $pCantMaxDashBoard; ?> env&iacute;os -->
					Gesti&oacute;n de env&iacute;os
                    </div>
                    <div class="panel-body">
						<div class="table-responsive" id="contenedor_tabla_error" style="display:none;" ></div>
						<div class="table-responsive" id="contenedor_tabla" >
							<table class="table table-striped envio-table" >
								<thead> 
										@permission('rotulo')
										<th>
											R&oacute;tulo
										</th>
										@endpermission
										@permission('cancelar')
										<th>
											Cancelar
										</th>
										@endpermission
										<th>
											Detalle
										</th>
										<th>
											Seguimientos
										</th>
										<th class="thHeaderGrid thCab" id="thFECHA_CREACION_YYYYMMDDHHMMSS"  onclick="fsortTable('FECHA_CREACION_YYYYMMDDHHMMSS');" order="" >
											Fecha
											<i class="fa fa-arrow-down fa-fw arrows_grilla" id="FECHA_CREACION_YYYYMMDDHHMMSS_ArrowDown" style="display:none;" ></i>
											<i class="fa fa-arrow-up fa-fw arrows_grilla" id="FECHA_CREACION_YYYYMMDDHHMMSS_ArrowUp" style="display:none;" ></i>
										</th>
										<th class="thHeaderGrid thCab" id="thTN"  onclick="fsortTable('TN');" order="" >
											TN
											<i class="fa fa-arrow-down fa-fw arrows_grilla" id="TN_ArrowDown" style="display:none;" ></i>
											<i class="fa fa-arrow-up fa-fw arrows_grilla" id="TN_ArrowUp" style="display:none;" ></i>
										</th>
										<th class="thHeaderGrid thCab" id="thESTADO_NOMBRE"  onclick="fsortTable('ESTADO_NOMBRE');" order="" >
											Estado
											<i class="fa fa-arrow-down fa-fw arrows_grilla" id="ESTADO_NOMBRE_ArrowDown" style="display:none;" ></i>
											<i class="fa fa-arrow-up fa-fw arrows_grilla" id="ESTADO_NOMBRE_ArrowUp" style="display:none;" ></i>
										</th>
										<th class="thHeaderGrid thCab" id="thUSUARIO"  onclick="fsortTable('USUARIO');" order="" >
											Carg&oacute; el env&iacute;o
											<i class="fa fa-arrow-down fa-fw arrows_grilla" id="USUARIO_ArrowDown" style="display:none;" ></i>
											<i class="fa fa-arrow-up fa-fw arrows_grilla" id="USUARIO_ArrowUp" style="display:none;" ></i>
										</th>
										<th class="thHeaderGrid thCab" id="thORIGEN_PROV_SUCU_NOMBRE"  onclick="fsortTable('ORIGEN_PROV_SUCU_NOMBRE');" order="" >
											Origen
											<i class="fa fa-arrow-down fa-fw arrows_grilla" id="ORIGEN_PROV_SUCU_NOMBRE_ArrowDown" style="display:none;" ></i>
											<i class="fa fa-arrow-up fa-fw arrows_grilla" id="ORIGEN_PROV_SUCU_NOMBRE_ArrowUp" style="display:none;" ></i>
										</th>
										<th class="thHeaderGrid thCab" id="thDESTINO_PROV_SUC_CALLE_NOMBRE"  onclick="fsortTable('DESTINO_PROV_SUC_CALLE_NOMBRE');" order="" >
											Destino
											<i class="fa fa-arrow-down fa-fw arrows_grilla" id="DESTINO_PROV_SUC_CALLE_NOMBRE_ArrowDown" style="display:none;" ></i>
											<i class="fa fa-arrow-up fa-fw arrows_grilla" id="DESTINO_PROV_SUC_CALLE_NOMBRE_ArrowUp" style="display:none;" ></i>
										</th>
										<th class="thHeaderGrid thCab" id="thTIPO_ENTREGA  onclick="fsortTable('TIPO_ENTREGA');" order="" >
											Tipo Entrega
											<i class="fa fa-arrow-down fa-fw arrows_grilla" id="TIPO_ENTREGA_ArrowDown" style="display:none;" ></i>
											<i class="fa fa-arrow-up fa-fw arrows_grilla" id="TIPO_ENTREGA_ArrowUp" style="display:none;" ></i>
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
<form id="formRotulo" target="_blank" method="post" action="{{ url('/') }}/getrotulo" >
{{ csrf_field() }}												
<input type="hidden" name="id" id="idRotulo" value="" />
</form>
<script>
var modelGrid = '';
@permission('rotulo')
	modelGrid += '<td class="table-text-button">';
	modelGrid += '	<div>';
	modelGrid += '		<button type="button" [%ESTADO_CODIGO_DISABLE%]="" onclick="getRotuloId([%ID%])" class="btn btn-barcode btn-gris btn-hover-azul" alt="Descargar" title="Descargar" >';
	modelGrid += '			<i class="fa fa-btn fa fa-ticket"></i>';
	modelGrid += '		</button>';
	modelGrid += '	</div>';
	modelGrid += '</td>';
@endpermission

@permission('cancelar')
	modelGrid += '<td class="table-text-button">';
	modelGrid += '	<div>';
	modelGrid += '		<button [|%ESTADO_CODIGO_DISABLE%|]="" type="button" onclick="cancelar([|%ID%|])" class="btn btn-gris btn-hover-rojo" alt="Cancelar" title="Cancelar" >';
	modelGrid += '			<i class="fa fa-btn fa fa-times-circle-o"></i>';
	modelGrid += '		</button>';
	modelGrid += '	</div>';
	modelGrid += '</td>';
@endpermission

	modelGrid += '<td class="table-text-button">';
	modelGrid += '	<button type="button" class="btn btn-gris btn-hover-azul" alt="Ver" title="Ampliar detalles de este envío" onclick="detalles([||%ID%||]);" >';
	modelGrid += '		<i class="fa fa-btn fa fa-search-plus"></i>';
	modelGrid += '	</button>';
	modelGrid += '</td>';
	
	modelGrid += '<td class="table-text-button">';
	modelGrid += '	<div>';
	modelGrid += '		<button type="button" onclick="seguimiento([|||%ID%|||])" class="btn btn-gris btn-svg btn-hover-azul"  alt="Ver seguimiento" title="Ver seguimiento" >';
	modelGrid += '			<svg class="icono_svg " ><use xlink:href="#icono-ver"></use></svg>';
	modelGrid += '		</button>';
	modelGrid += '	</div>';
	modelGrid += '</td>';
	
	modelGrid += '<td class="table-text"><div>[%FECHA_CREACION%]&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td>';
	
	modelGrid += '<td class="table-text"><div>[%TN%]&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td>';
	
	modelGrid += '<td class="table-text"><div class="dvEstado-[{%ID%}]">[%ESTADO_REPO%]&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div></td>';
	
	modelGrid += '<td class="table-text"><div>[%USUARIO%]</div></td>';
	
	<!-- [%PROV_ORIGEN_NOMBRE%] -->
	modelGrid += '<td class="table-text" >';
	modelGrid += '<div>Sucursal [%ORIGEN_SUCURSAL_NOMBRE%]</div>';
	modelGrid += '</td>';
	
	modelGrid += '<td class="table-text">';
	modelGrid += '<div>[%PROV_DESTINO_NOMBRE%] [%DESTINO_SUCURSAL_NOMBRE%] [%DESTINO_CALLE%] [%DESTINO%]</div>';
	modelGrid += '</td>';
	modelGrid += '<td class="table-text">';
	modelGrid += '<div>[%TIPO_ENTREGA%]</div>';
	modelGrid += '</td>';

	$(document).ready(function(){
		activarLink('dashboard');  
	});
</script>
<?php echo $modals; ?>
@include('envio.tablaDetalleEnvio')
