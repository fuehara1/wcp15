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
</style>

<script src="{{ asset('js/cpa.js') }}"></script>

<div class="envio">
	<div class="row">
		<div class="col-xs-12">
			<h1 class="page-header">CPA y Normalización</h1>
		</div>
		
		<div class="col-xs-12">
			Ahora podes adquirir el servicio de CPA y Normalización desde nuestra Sucursal Virtual. Finalizado el pago te llegará un email con la confirmación de la compra junto al servicio elegido y en las próximas 24 hs. te estaremos enviando las credenciales para acceder al mismo!
		</div>	
   </div>

	<div class="panel panel-default">
		<div class="panel-heading"></div>  
		


		<div class="panel-body">
			<form action="{{ url('cpa_normalizacion') }}" method="POST" id="formCPA" class="form-horizontal">
        {{ csrf_field() }}
				<br><br>
				<div class="form-check">
				  <label class="form-check-label" for="servicio_30">
				    <span style="font-weight:bold;">
							¡Pedí tu demo por única vez! Servicio equivalente a 30 transacciones. ¡Gratis!
						</span>
				  </label>
				  <input class="form-check-input" type="radio" name="servicio" value="servicio_30">
				</div>
				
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

				<div class="panel panel-default">          
					<div class="panel-body">
						<div class="col-xs-12">
							<div class="tab-content clearfix">
			          <div class="row">
			          	<div class="col-md-6">Seleccione el servicio</div>
			          	<div class="col-md-6">
										<div class="form-check">
										  <input class="form-check-input" type="radio" name="servicio" value="servicio_100">
										  <label class="form-check-label" for="servicio_100">
										    Quiero 100 transacciones por $500.- Pesos
										  </label>
										</div>
										<div class="form-check">
										  <input class="form-check-input" type="radio" name="servicio" value="servicio_500" checked>
										  <label class="form-check-label" for="servicio_500">
										    Quiero 500 transacciones por $1000.- Pesos
										  </label>
										</div>
										<div class="form-check">
										  <input class="form-check-input" type="radio" name="servicio" value="servicio_1000" checked>
										  <label class="form-check-label" for="servicio_1000">
										    Quiero 1000 transacciones por $1500.- Pesos
										  </label>
										</div>

									</div>
								</div>

			        </div>
						</div>
					</div>					
				</div>

				<div class="col-xs-12">
					<div class="tab-content clearfix">
						{{-- <input type="hidden" class="id_envio" id="id_envio" value="" >	
						<input type="hidden" id="flagF5" name="flagF5" value="{{ $flagF5 }}"> --}}
						<div class="row">
							<div class="alert alert-info alert-dismissable fade in" style="display:none;" id="divalerta">
								<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
								<p id="mensaje_alerta"></p>
							</div>
							
							<p class="mensaje-pickup"></p>
							<div id="panel1" class="tab-pane fade in active" role="tabpanel">
								<div class="col-xs-10 ">												
									<div class="form-group">
										<label for="username" class="col-sm-5 control-label v-alineacion" id="username-label"  >
											Nombre de Usuario
										</label>
										<div class="col-sm-6 v-alineacion" >
											<input title="Nombre de Usuario" type="text" name="username" id="username" class="form-control " maxlength="6">
											<span>El mismo debe estar compuesto por 3 Letras y 3 Números, sin espacios ni caracteres especiales.</span>
										</div>
									</div>

									<div class="form-group">
										<label for="name" class="col-sm-5 control-label v-alineacion" id="name-label" maxlength="100">
											Nombre y Apellido
										</label>
										<div class="col-sm-6 v-alineacion" >
											<input title="Nombre y Apellido" type="text" name="name" id="name" class="form-control " maxlength="6">
										</div>
									</div>
									
									<div class="form-group">
										<label for="telephone" class="col-sm-5 control-label v-alineacion" id="telephone-label">
									 		Teléfono
									 	</label>
										<div class="col-sm-6 v-alineacion">
											<input title="Teléfono" type="text" name="telephone" id="telephone" class="form-control " maxlength="15">
										</div>
									</div>

									<div class="form-group">
										<label for="email" class="col-sm-5 control-label v-alineacion" id="email-label">
									 		Correo Electrónico
									 	</label>
										<div class="col-sm-6 v-alineacion">
											<input title="Correo Electrónico" type="email" name="email" id="email" class="form-control " maxlength="100">
										</div>
									</div>

									<div class="form-group">
										<div  class="col-sm-offset-1 col-sm-12">
											<button style="float:right" id="btnmodificar" type="button" onClick="validarCampos()" class="btn btn-default boton-primary" data-original-title="">
												<i class="fa fa-edit"></i>
												<span id="lbl_modificar">
													Guardar
												</span>
											</button>
										</div>
									</div>			
								</div>
							</div>
						</div>
	        </div>
				</div>
			</form>	
		</div>
	</div>
</div>

<?php echo $modals ?>
@endsection
