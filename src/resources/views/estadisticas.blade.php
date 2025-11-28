@extends('mcr.menu_completo')
@section('contenido_pagina')

<style>

  
  *,
  :after,
  :before {
    /* box-sizing: border-box; */
  }
  html {
    /* font-size: 10px; */
    -webkit-tap-highlight-color: transparent
  }
  .divcontenedorgraficos {
    
    letter-spacing: 1px;
  }
  
  
</style>
{{-- <script src="{{ url('/js/chart.js') }}"></script> --}}
<script type="text/javascript" src="{{ url('/backend/js/frontend.js') }}"></script>
<div id="app-layout">

@include('svgs')	
	
<style>
.panel-heading-saldo{
	min-height:107px !important;
}
.footer2{
    position: fixed;
    width: calc(100% - 6em);
    bottom: 0;
    margin-top: 3em;
}


@media screen and (max-width:767px) {
  	 .footer2{
        width: 100%;
    }
}


</style>	

    <div id="wrapper" class="container-fluid bg-correo-very-light-grey px-5 mb-5">
        {{-- <nav class="navbar navbar-default navbar-static-top *topbackimagen"  style="border-top: solid 4px #165394;/*border-bottom: solid 4px #165394;*/background: #FFC300; padding-bottom:4px;" >
            @include('templates.nav_header') 
        </nav> --}}
<div id="page-wrapper" style="min-height: 340px;margin-left:0px;">
	    <div class="row">
                <div class="col-md-9">
                    <h3 class="page-header font-Gilroy-SemiBold mt-3" style="padding-bottom: 10px;" title="De un solo vistazo en esta página podés conocer tus principales estadísticas"><!--span class="fa fa-area-chart fa-fw" style="font-size:2em;vertical-align:middle;color:#aaa"></span--> Tus estadísticas</span></h3>
					
                </div>
            </div>
			<div class="row">  
            <!-- /.row -->
            <div class="col-sm-12">
 <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">


		<div class="panel panel-default card card-body" style="border:none;">	  
			<div class="panel-heading card-header" style="background: transparent; border-bottom:none;">
			<h3 class="panel-title" style="font-size:20px;">Dale un vistazo a todos tus movimientos</h3>
			<h5 style="color:var(--color-correo-tertiary); font-size:17px;">Representación gráfica de tu panel de control</h5>
			</div>		
			<div class="panel-body" id="divmetricas" >
							<!-- /.panel -->

				<div class="divcontenedorgraficos mb-3">
				 
					<div class="mb-md-4 mb-lg-0 col-lg-4 col-md-6 divgraficos card card-body shadow-sm rounded-panel mx-lg-4" style="max-width: 450px; height:334px;">
						<h4 class="d-flex justify-content-center">Cargando...</h4>
            <img src="{{ url('/img/carga1.svg')}}" class="align-self-center w-50 blink_me mt-4" style="width:40%" />
						{{-- <img src="{{ url('/img/grafo_barra.png') }}" class="align-self-center w-50 blink_me mt-4"> --}}
					</div>
					<!--div class="row"-->
					<div class="mb-md-4 mb-lg-0 col-lg-4 col-md-6 divgraficos card card-body shadow-sm rounded-panel mx-lg-4" style="max-width: 450px; height:334px;">
						<h4 class="d-flex justify-content-center">Cargando...</h4>
            <img src="{{ url('/img/carga1.svg')}}" class="align-self-center w-50 blink_me mt-4" style="width:40%" />
						{{-- <img src="{{ url('/img/grafo_linea.png') }}" class="align-self-center w-50 blink_me mt-4"> --}}
					</div>
					<!--/div-->
					<div class="mb-md-4 mb-lg-0 col-lg-4 col-md-6 divgraficos card card-body shadow-sm rounded-panel mx-lg-4" style="max-width: 450px; height:334px;">
						<h4 class="d-flex justify-content-center">Cargando...</h4>
            <img src="{{ url('/img/carga1.svg')}}" class="align-self-center w-50 blink_me mt-4" style="width:40%" />
						{{-- <img src="{{ url('/img/grafo_torta.png') }}" class="align-self-center w-50 blink_me mt-4"> --}}
					</div>
				
				</div>


							<!-- /.panel-body -->						   
						<!-- /.panel -->
			</div>
		</div>


                </div>
                <!-- /.col-lg-12 -->
                </div>
                <!-- /.col-lg-4 -->
            </div>
            <!-- /#page-wrapper -->
        </div>
     </div>
 
 
 <!-- MODALS GENERICOS -->
  <div class="modal " id="myModalGenerico" role="dialog" data-backdrop="static" >
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title" id="mensajeModalTitleGen" >Mensajes</h4>
        </div>
        <div class="modal-body" id="mensajeModalBodyGen" >
        </div>
        <div class="modal-footer" id="mensajeModalFooterGen" >
		  <button type="button" class="btn btn-default" data-dismiss="modal">Aceptar</button>
        </div>
      </div>
    </div>
  </div> 
  <!-- MODAL LOADING -->
  <div class="modal" id="modalLoading" role="dialog" data-backdrop="static">
    <div class="modal-dialog modal-sm">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="msgLoading" >Cargando...</h4>
        </div>
        <div class="modal-body" id="dvLoading" >
		</div>
      </div>
    </div>
  </div>
  <!-- END LOADING-->
 
 {{-- @endsection --}}
   
 {{-- @include('mcr.footer') --}}
    

<script>
	
$(document).ready(function(){	

	
	//$('#liestadisticaslink').addClass('active');
	
	cargarMetricas();
	
});


function cargarMetricas(){
	$.ajax({
		type:'GET',
		url: '{{ url('/metricas') }}',
		success: function(r){
				//debugger;
				if (r != undefined){
					$('#divmetricas').html(r);
					activarGrafos();
				} else {
					$('#divmetricas').html('Ocurrió un error al procesar tus estadísticas, por favor <a href="JavaScrtip:void(0)" onclick="cargarMetricas">recargá desde aquí</a> las mismas. Gracias');
				}
			},
		error: function(){
			$('#divmetricas').html('Ocurrió un error al procesar tus estadísticas, por favor <a href="JavaScrtip:void(0)" onclick="cargarMetricas">recargá desde aquí</a> las mismas. Gracias');
		}
			
	});
}


</script>
 {{-- @include('templates.footer')  --}}
 
</div>
@include('mcr.footer2')
@endsection
{{-- @include('mcr.footer') --}}

{{-- </html> --}}

<?php 
    $var = "";

    if (!empty(session("popupup"))){
        $pickpus = session("popupup");

        foreach ($pickpus as $p ) {
            $fecha_user = new \Carbon\Carbon(Auth::user()['attributes']['created_at']);             
            
            $var = $p->Fec_Inicio;
            $var2 = substr($var,0,11);
            $var_nueva = new \Carbon\Carbon($var2);  

            if($fecha_user <= $var_nueva) break;
            
        }
    }    
?>

<script type="text/javascript">
    const pick ="<?php echo $var; ?>";
    fecha_user = "<? echo Auth::user()['attributes']['created_at'];?>";
    if(pick != ""){        
        if (fecha_user <= pick) {
            var url = "{{url('/')}}/message-home";         
            $(location).attr('href', url);
        }      
    }

</script>
