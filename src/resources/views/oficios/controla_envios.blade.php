@extends('layouts.app_correo_inicio') 
@section('content')
<style>
.dvMainOptionsContainer{width:100%;}
.dvLOptionsContainer{width:33%;float:left;font-size:18px;padding-right:25px;text-align:right;}
.dvCOptionsContainer{width:33%;float:left;font-size:18px;padding-right:25px;text-align:right;}
.dvROptionsContainer{width:33%;float:left;font-size:18px;padding-left:25px;text-align:left;}
</style>
<script>
    jQuery(document).ready(function(){   
		$('.liNavegacion').removeClass('active');
		$('#lienviolink').addClass('active');
    });
</script>
<div class="envio">				
    <div class="row">
                <div >
                    <h1 class="page-header"><!--span class="fa fa-truck fa-fw" style="font-size:2em;vertical-align:middle;color:#aaa"></span-->Enviar Mi Paquete</h1>
                </div>
                <!-- /.col-lg-12 -->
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
				</div>
	</div>  
	<div class="panel panel-default">
		<div class="panel-heading">
			<h3>Tienes envíos pendientes :</h3>
		</div> 
		<div class="row" >
			<div style="border: 1px solid #cecece;border-radius: 5px;font-size: 0.8em;color: #728798; margin:0 auto; margin:25px;">
						<ul>
							<li> Desde : {{ $provinciaOrig }},  {{ $localidadOrig }} </li>
							<li> Hasta: {{ $provinciaDest }}, {{ $localidadDest }}	</li>	
                      	</ul>
			</div>
		</div>						
		<!-- Bootstrap Boilerplate... -->		
		<div class="divcontenedorgraficos" style="font-size:1.2em">
 						@permission('envios')     
							<!--div class="col-lg-4 col-md-6 divcuadros ">
												<div class="divlbl1">
											¿Quer&eacute;s crear un nuevo envío?<br/>
											<span style="color:#888">Se eliminarán los anteriores y se creará uno nuevo</span>
											</div><br><br>
											<div style="position: absolute; bottom: 10px;  width: 100%;">
											<button class="btn btn-success boton-transicion"  type="button" onclick="window.location.href='envio?flush=TRUE';" ><svg class="icono_svg" style="font-size:1.4em;vertical-align:text-top;"><use xlink:href="#icono-agregar-envio"></use></svg> CREAR NUEVO</button>
							
									</div>
							</div -->
							<div class="col-lg-6 col-md-6 divcuadros ">
										<diV class="divlbl1">
										¿Quer&eacute;s mantener los envios pendientes?<br/>
										<span style="color:#888">Permite agregar envíos manteniendo los previamentes cargados</span></diV><br><br>
										<div style="position: absolute; bottom: 10px;  width: 100%;">
										<button class="btn btn-success boton-transicion"  type="button" onclick="window.location.href='envio';" ><svg class="icono_svg" style="font-size:1.4em;vertical-align:text-top;"><use xlink:href="#icono-agregar-lista"></use></svg> MANTENER ENVÍOS</button>
										</div>
							</div>
						@endrole	
						@permission('pedidos')
						<div class="col-lg-6 col-md-6 divcuadros ">
										<div class="divlbl1">
										¿Pagar tus envíos pendientes?<br/>
										<span style="color:#888;">Pagar los envíos previamente cargados</span>
										</div><br><br>
										<div style="position: absolute; bottom: 10px;  width: 100%; marbin">
										<button class="btn btn-success boton-transicion" type="button" onclick="window.location.href='checkout?_method=checkout';" ><svg class="icono_svg" style="font-size:1.4em;vertical-align:text-top;"><use xlink:href="#icono-pagar"></use></svg> PAGAR</button>
										</div>
						</div>
						@endrole
        </div>
		<br/><br/>	
	</div>
 </div>	
{!! $modals !!}
@endsection
