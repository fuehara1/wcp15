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

<!-- <script src="{{ asset('js/cpa.js') }}"></script> -->
<script src="{{ asset('js/validate.js') }}"></script>
<script src="{{ asset('js/envios.js') }}"></script>

<div class="envio">
	<div class="panel panel-default">
		<div class="panel-heading"></div>  
		


		<div class="panel-body">
			<form action="{{ url('subir_archivo') }}" method="POST" id="form_archivos" class="form-horizontal" enctype="multipart/form-data">
                 {{ csrf_field() }}
				<br><br>
			
				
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


				<div class="col-xs-12">
					<div class="tab-content clearfix">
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
											Subir Archivo para Responsable Inscripto
										</label>
										<div class="col-sm-6 v-alineacion" >
											<input title="Subir archivos" type="file" name="archivo_nombre" id="archivo_nombre" class="form-control">
										</div>
									</div>
                  <div class="form-group">
										<label for="username" class="col-sm-5 control-label v-alineacion" id="username-label"  >
											Subir Archivo para Monotributista y Consumidor Final
										</label>
										<div class="col-sm-6 v-alineacion" >
											<input title="Subir archivos" type="file" name="archivo_nombreCF" id="archivo_nombreCF" class="form-control">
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

<script>
    function validarCampos(){
        var archivo = $('#archivo_nombre').val();
        var archivoCF = $('#archivo_nombreCF').val();
        var mensaje = '';
        
        if(archivo == ""){
            mensaje +=' Seleccione un Archivo para Responsable Inscripto, ';
        }
        if (archivoCF=="") {
          mensaje +='Seleccione un Archivo para Monotributista y Consumidor Final';

        }

        if(mensaje != ''){
            var texto = 'Por favor verifique los suguientes campos:';
            alert(texto+mensaje);
        } else {
            $("#form_archivos").submit();
        }
    }

</script>

@endsection
