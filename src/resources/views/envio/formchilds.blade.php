@extends('mcr.menu_completo')
@section('contenido_pagina')
<script src="{{ asset('js/envios.js') }}"></script>
<script src="{{ asset('js/pager.js') }}"></script>
<script src="{{ asset('js/envios/childs.js') }}"></script>
<link rel="stylesheet" href="{{ asset('css/envios/childs.css') }}" type="text/css" media="all" />
<!-- <style>

.footer2{
	position: fixed;
	width: calc(100% - 6em);
	bottom: 0;
	margin-top: 3em;
}



@media screen and (max-width:767px) {

.footer2
	{
	width: 100%;
	}
}


</style> -->
<style>
    .table-header,.table-text.text-center{
        color: #49454F !important;
    }
</style>
<script>
var	pag = "0";
var	sortc = "FECHA_CREACION";
var	sortr = "1";
var templateurl = "listadochilds";
var eltoken = "<?php echo csrf_token() ?>";
var laurl= "{{ url('/') }}";

//   $(document).ready(function() {
//       if (!$('#flag').length) {
//          $('#fCla').addClass('container');
//          $('#fCla').addClass('fixed-bottom mt-1');
//       }
//    });
</script>

<div class="minHContainer container-fluid bg-correo-very-light-grey px-5 envio">
    <div class="row  justify-content-center">
    <div style="col-12 mx-5 ">

		<div >
            <h3 class="fw-semibold mt-3"><!--svg class="icono_svg"   style="color: #aaa;font-size: 1.7em;vertical-align: middle;" ><use xlink:href="#icono-usuario-paquete"></use></svg--> <?php echo $titulo; ?></h3>
		</div>
        <div class="mt-4">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
				@permission('envios')
                <li class="nav-item col-xs-3" >
                    <a class="nav-link" href="{{url('/mis-envios')}}" >
                        Pendientes
                    </a>
                </li>
				@endpermission

				@permission('envios_operaciones')
                <li class="nav-item col-xs-3" >
                    <a class="nav-link" href="{{url('/listadooperaciones')}}" >
                        Pagados
                    </a>
                </li>
				@endpermission

                <!-- <li class="nav-item col-xs-3" >
                    <a class="nav-link" href="{{url('/listadoconsultas')}}" >
                        Consulta
                    </a>
                </li> -->
                <li class="nav-item col-xs-3" id="li_pendientes" role="presentation">
                    <button class="nav-link active" data-bs-toggle="tab" href="#pendientes" id="destino" role="tab">
                    Env&iacute;os de usuario 
                    </button>
                </li>
            </ul>
            <div class="tab-content clearfix" id="myTabContent">
			    <div id="pendientes" class=" tab-pane fade show active" role="tabpane5">
                    <!-- Bootstrap Boilerplate... -->
                    <div class="row">
                         <div class="col-lg-12 pt-1">
                            <!-- Current Envios -->
                                <div class="panel panel-default">
                                    <div class="panel-body">
                                        <div class="mb-4 text-right botonesSeleccion d-flex justify-content-end" >
                                            <button class="btn btn-correo-primary" onclick="cambiarEnvios();" ><!-- svg class="icono_svg"><use xlink:href="#icono-toma-paquete"></use></svg--> Tomar control</button>&nbsp;
                                        </div>
                                        <div class="table-responsive" id="contenedor_tabla" >
                                        </div>
                                    </div>
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</div>
                        {{--<div class="col-lg-12 text-center">
                             <button class="btn btn-correo-tertiary" id="btnGoBack" onclick="goto('{{ url('/') }}/{{ $goback }}');"> -->
                                <!--i class='fa fa-tachometer fa-tachometer'></i><i class='fa fa-angle-left fa-fw'></i-->{{ $gobacktxt }}</a>
                            <!-- </button><br/><br/> 
                        </div>--}}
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
<br><br>
@include('chatbot')
<!-- <div id='fCla'> -->
	@include('mcr.footer2')
<!-- </div> -->
<?php //echo $modals; ?>
@include('modals_containers',['fade' => 'fade','size' => 'modal-lg'])
@endsection


    
