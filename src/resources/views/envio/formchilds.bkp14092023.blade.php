@extends('layouts.app_correo')
@section('content')
<script src="{{ asset('js/envios.js') }}?v={{ filemtime(public_path('js/envios.js')) }}"></script>
<script src="{{ asset('js/pager.js') }}?v={{ filemtime(public_path('js/pager.js')) }}"></script>
<script src="{{ asset('js/envios/childs.js') }}?v={{ filemtime(public_path('js/envios/childs.js')) }}"></script>
<link rel="stylesheet" href="{{ asset('css/envios/childs.css') }}?v={{ filemtime(public_path('css/envios/childs.css')) }}" type="text/css" media="all" />
<script>
var	pag = "0";
var	sortc = "FECHA_CREACION";
var	sortr = "1";
var templateurl = "listadochilds";
var eltoken = "<?php echo csrf_token() ?>";
var laurl= "{{ url('/') }}";
</script>
<div class="envio">
    <div class="row">
		<div >
			<h1 class="page-header"><!--svg class="icono_svg"   style="color: #aaa;font-size: 1.7em;vertical-align: middle;" ><use xlink:href="#icono-usuario-paquete"></use></svg--> <?php echo $titulo; ?></h1>
		</div>
    </div>
    <!-- Bootstrap Boilerplate... -->
    <div class="row">
         <div class="col-lg-12">
            <!-- Current Envios -->
                <div class="panel panel-default">
                    <div class="panel-heading">
                        Env&iacute;os de otros usuarios
                    </div>
                    <div class="panel-body">
						<div class="table-responsive" id="contenedor_tabla" >
						</div>
						<div class="text-right botonesSeleccion" >
							<button class="btn btn-primary" onclick="cambiarEnvios();" ><!-- svg class="icono_svg"><use xlink:href="#icono-toma-paquete"></use></svg--> Tomar control de los seleccionados</button>&nbsp;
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


    
