@extends('layouts.app_correo')
@section('content')
<script src="{{ asset('js/envios.js') }}"></script>
<script src="{{ asset('js/pager.js') }}"></script>
<script src="{{ asset('js/datelang_bootstrap.js') }}"></script>	
<script src="{{ asset('js/envios/operaciones.js') }}"></script>
<link rel="stylesheet" href="{{ asset('css/envios/operaciones.css') }}" type="text/css" media="all" />
<script>
var dashenviostokn = '<?php echo csrf_token() ?>';
var dashurl= "{{ url('/') }}";
var	pag = "0";
var	sortc = "FECHA_CREACION";
var	sortr = "1";
var templateurl = "listadooperaciones";
var eltoken = "<?php echo csrf_token() ?>";
var laurl= "{{ url('/') }}";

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
						<button style="float:right;" class="btn btn-success" id="btnConsulta" onclick="consultar();" ><!--svg class="icono_svg" style="font-size:1.3em"><use xlink:href="#icono-buscar-paquete"></use></svg--> Consultar</button>
						<button style="float:right;margin-right:10px;" class="btn btn-success" id="btnLimpiarCampos" onclick="limpiar();" ><!--i class="fa fa-btn fa fa-caret-left"></i-->&nbsp;Limpiar filtro</button>
						<button style="float:right;" class="btn btn-success" id="btnLimpia" onclick="nuevabusqueda();" ><!--i class="fa fa-btn fa fa-caret-left"></i-->&nbsp;Nueva b&uacute;squeda</button>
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
                        Env&iacute;os del usuario
                    </div>
                    <div class="panel-body">
						<div class="table-responsive" id="contenedor_tabla" >
						</div>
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
<form id="formRotulo" target="_blank" method="post" action="{{ url('/') }}/getrotulo" >
{{ csrf_field() }}												
<input type="hidden" name="id" id="idRotulo" value="" />
</form>
<?php echo $modals; ?>
@endsection


    
