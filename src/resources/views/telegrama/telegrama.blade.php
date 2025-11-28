@extends('layouts.app_correo')
@section('content')

<style>
.hide{
	display:none;
}
</style>
<style class="cp-pen-styles">
@keyframes arrows {
  0% {
    border-left: 10px solid transparent;
    border-bottom: 10px solid transparent;
    transform: translate(0.33333px, -20.33333px) rotate(-45deg);
  }
  10%, 90% {
    border-left: 10px solid transparent;
    border-bottom: 10px solid transparent;
  }
  50% {
    border-left: 10px solid rgba(0, 0, 0, 0.4);
    border-bottom: 10px solid rgba(0, 0, 0, 0.4);
    transform: translate(0.33333px, 0px) rotate(-45deg);
  }
  100% {
    border-left: 10px solid transparent;
    border-bottom: 10px solid transparent;
    transform: translate(0.33333px, 20.33333px) rotate(-45deg);
  }
}
#spTolerancia{/*font-size:14px;font-weight:bold;*/}
#spLargo{font-size:14px;font-weight:bold;display:none;}
#spAncho{font-size:14px;font-weight:bold;display:none;}
#spAltura{font-size:14px;font-weight:bold;display:none;}
#envio-largo{display:inline;}
#envio-ancho{display:inline;}
#envio-espesor{display:inline;}
.clsEnvioPeso{display:inline;}
.botonLi1{margin-left:-33px;}
.botonLi3{margin-left:35px;}
.mensaje-pickup{font-weight:bold;color:#152663;}
</style>
<style class="cp-pen-styles">
	
@-webkit-keyframes rebote {
  0%,
  20%,
  50%,
  80%,
  100% {
    -webkit-transform: translateX(65px);
    transform: translateX(65px);
  }
  40% {
    -webkit-transform: translateX(50px);
    transform: translateX(50px);
  }
  60% {
    -webkit-transform: translateX(60px);
    transform: translateX(60px);
  }
}
@-moz-keyframes rebote {
  0%,
  20%,
  50%,
  80%,
  100% {
    transform: translateX(65px);
  }
  40% {
    transform: translateX(50px);
  }
  60% {
    transform: translateX(60px);
  }
}
@keyframes rebote {
  0%,
  20%,
  50%,
  80%,
  100% {
    -ms-transform: translateX(65px);
    transform: translateX(65px);
  }
  40% {
    -ms-transform: translateX(50px);
    transform: translateX(50px);
  }
  60% {
    -ms-transform: translateX(60px);
    transform: translateX(60px);
  }
}
.page-header{
  margin-left: 15px;
}	
.arrowderecha {
  opacity: 0.2;
  position: fixed;
  top: 50%;
  right: 0;
  margin-top: -20px;
  width: 40px;
  height: 40px;
  background-image: url("{{ url('/') }}/img/flechaderecha.svg");
  background-size: contain;
}
.rebote {
  -webkit-animation: bounce 2s infinite;
  animation: rebote 2s infinite;
}
#page-wrapper{
    margin: 0 auto;
    width: 90%;
}
.spReq{color:red;font-weight:bold;font-size:19px;margin-left:5px;}
.descripcion{ font-size:10px;}

@media (min-width: 1200px){
	.encabezado {
		margin-left: 130px;
	}
}

.col-sm-12.encabezado {
    margin-bottom: 45px;
}

.col-sm-12.encabezado p {
    font-weight: bold;
	text-align: center;
}

/*  Always set the map height 
	explicitly to define the size of the div
	* element that contains the map. 
*/
															  
	#map {
		height: 100%;
		width: 100%;
	}
  
	.map {
		height: 400px;
		width: 60%;
		margin-bottom: 20px;
		 margin-left: 26%;														
	}
	
	.encabezado .col-sm-3 {
		margin-left: 7%;
	}

	
	.showMap{
		display:none;
	}
	
	@media screen and (min-width: 765px) and (max-width: 1040px) {
		input#envio-destino-telefono{
			    width: 85%;
				margin-left: 10px;
		}
		
		input#envio-destino-celular{
				width: 85%;
				margin-left: 10px;
		}
	}
	
	span.datosSucursal {
		font-size: 10px;
		margin-top: -6px;
		margin-left: 10px;
		display: block;
	}
	
	.envio .encabezado label { width: 200px; }
	
	/*
	label.no-disponible {
		font-size: 12px;
		color: lightgray;
	}
	*/
	/*
	 * 19-06-2019 : SP - Lockers no disponibles
	 */
	 
</style>
<script>
	var eltoken = "<?php echo csrf_token() ?>";
	var laurl= "{{ url('/') }}";
</script>
<script src="{{ asset('js/telegrama.js') }}"></script>
{{--  div de ayuda que se activa con mouseover o focus  --}}

<div class="envio">
    <div class="row">
		<div class="col-xs-12">
			<h1 class="page-header">Telegrama Corte Suprema</h1>
		</div>
		<div class="col-xs-12">
			Aca va el texto que quiere la gente de marketing...
		</div>
		<!-- /.col-lg-12 -->
    </div>
	<div class="panel panel-default">
		<div class="panel-heading">		
			Vas a <span id="etiqueta-datosdel" style="font-weight:bold;">pagar</span>                       
		</div>            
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
			<!-- New envio Form -->	
			<!-- Nav tabs -->
			<div class="col-xs-12">
				<!-- Nav tabs -->
				
				<!-- Tab panels -->
				<div class="tab-content clearfix">
                    <form action="{{ url('telegramas') }}" method="POST" id="formEnvioAgregar" class="form-horizontal">
                                {{ csrf_field() }}
								<input type="hidden" class="id_envio" id="id_envio" value="" >	
								<input type="hidden" id="flagF5" name="flagF5" value="{{ $flagF5 }}">
                        <!-- envio Name -->
                          <!-- Origen  -->        
                        <div class="row">
							<!--Panel 1-->
										<div class="alert alert-info alert-dismissable fade in" style="display:none;" id="divalerta">
											<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
											<p id="mensaje_alerta"></p>
										</div>
										<p class="mensaje-pickup"></p>
										<div id="panel1" class="tab-pane fade in active" role="tabpanel">
											<div class="col-xs-10 ">												
													<div class="form-group">
														<div class="col-sm-3"><label for="cp" id="envio-origen-fantasia-label" maxlength="40">Referencia / Nro Expediente</label></div>
														<div class="col-sm-7">
															
															<input title="Referia/Nro Expediente" type="text" name="nroexpediente" id="nroexpediente" class="form-control " maxlength="20">
														</div>
														<div class="col-sm-2">

															<button style="float:right" id="btnmodificar" title="Haicendo click guardo lo cargado del Telegrama corte suprema" type="button" onclick="validarCampos()" class="btn btn-default boton-primary ayudita" data-original-title="Haciendo click o tab en este botón modificas el paquete consignado con su información de remitente y destino a la lista de tus envíos">
																<i class="fa fa-edit"></i> <span id="lbl_modificar">Guardar Telegrama</span>
															</button>
														</div>
													</div>
													<!-- FIN ORIGEN  -->			
												</div>
										</div>
						</div>
                    </form>
                </div>
			</div>
		</div>					
	</div>
    <!-- Bootstrap Boilerplate... -->
    <div class="row">
         <div class="col-lg-12">
            <a name="detalles"></a>
            <!-- Current Envios -->
			<div class="panel panel-default">
				<div class="panel-heading">
					Telegramas Pendientes para ser pagados
				</div>
				<div class="panel-body " id="divListado">
					<div class="table-responsive dvEnvios">
					<?php echo $tabla ?>
					</div>
					<input type="hidden" id="cant_envios" value="<?php echo $cant_envios; ?>" />
				</div>
			</div>
			<?php if ($cant_envios > 0){ ?>
				<div style="margin-bottom:50px;float:left;">
					<button class="btn btn-primary " onclick="borrarSel();" ><i class="fa fa-btn fa-trash"></i>&nbsp;Borrar seleccionados</button>
				</div>
			<?php } ?>
			<div style="margin-bottom:50px;float:right;padding-right:25px;">
				<?php if ($cant_envios > 0){ ?>
				<form action="{{ url('checkout/') }}" method="GET" id="frmpedido">					
						{{ csrf_field() }}
						{{ method_field('checkout') }}
						@permission('pedidos')
						<button type="button" onclick="enviarpedido()" class="btn *btn-success *boton-siguiente btn-primary *btn-activo  " id="btnpedido" title="Hacer pedido de los paquetes seleccionados" style="margin-top:2px;color:#fff;background-color:#6AA842;padding-left:20px">
							<div style="float:left;width:52px;"><div></div></div> Cotizar
						</button>
						@endpermission						
				</form>
				<?php } ?>
			</div>
        </div>
    </div>
 </div>


<form action="{{ url('checkout_telegrama') }}" method="POST" id="formEnvioCotizar" class="form-horizontal" onsubmit="return false;" >
	{{ csrf_field() }}
	<input type="hidden" class="id_envio" id="id_envios" name="id_envios" value="" >	
</form>
<!-- script src="/js/ayudita.js"></script-->
<?php echo $modals; ?>
<!-- MODALS ZONAS -->
<div class="modal " id="modalZonas" role="dialog" data-backdrop="static" data-keyboard="false">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" id="btnX2">&times;</button>
				<h4 class="modal-title" id="modalZonasMensaje" >Mensaje</h4>
			</div>
			<div class="modal-body" id="modalZonasBody" ></div>
			<div class="modal-footer" id="modalZonasFooter" >
				<button type="button" class="btn btn-default" data-dismiss="modal">Aceptar</button>
			</div>
		</div>
	</div>
</div> 
<script>
	function enviarpedido(){
		var idsenv = obtenerIds();
		var idsenvCan = obtenerCantidadIds();
		if (idsenv == ""){
			alert2("Debe seleccionar al menos un Telegrama para poder continuar");
		} else 	{
			console.log(idsenvCan);
			if (idsenvCan == 1){
			// VALIDAR SI VIENE MAS DE UNA Sucursal
				var suc = new Array();
				$(".panel-body").find(".chkSelecTodosId.chkboxes").each(function(){
					var clasesCheck = $(this).attr("class");
					var claseSucursal = clasesCheck.split(" ");							

					if(  $( this ).prop("checked") == true  ){
						suc.push(claseSucursal[ claseSucursal.length - 1 ]);					
					}
				});

				var flag = false;
				var anterior = "";

				for(var i=0; i < suc.length;i++ ){			
					if(anterior == "" || anterior == suc[i]){
						anterior = suc[i];
					}else{
						flag = true;
					}
				}

				if(flag==true){
					alert2("Para cotizar debe seleccionar solo un Telegrama");
				}else{

					//irConAjax('{{ url('checkout/') }}',"loading3('Estamos cotizando tu pedido...','<img src=\"/img/cubitozoomgira.gif\" />',undefined,'blink_text')",'GET','frmpedido');
					loading();
					setTimeout(function(){
						$("#id_envios").val(obtenerIds());
						document.getElementById("formEnvioCotizar").submit();	
					},500);		
				}
			}else{
				alert2("Para cotizar debe seleccionar solo un Telegrma");
			}
		}
	}
</script>
<!-- END MODALS -->
<!-- V20180729GCSP -->
@endsection
