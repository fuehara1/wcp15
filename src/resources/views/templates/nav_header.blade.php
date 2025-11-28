@include('svgs')	
<link rel="stylesheet" href="{{ url('/css/extras.css') }}" type="text/css" media="all" />
<script>
//20180816GC
var tiempoFuera;
jQuery(document).ready(function(){
	{{-- 
	esto no pudo ser resuelto directamente desde bootstrap es para evitar que el seteo
	del breackpoint del menu hamburguer realizado a través de css no despliegue automáticamente
	el menú en el onload. Un asco pero funciona ;-)   
	/*setTimeout(function(){*/
	/*if (document.body.clientWidth < 900) {
	 $('#app-navbar-collapse').css('display','none');
	}*/
	/*},2000);*/	  
	--}}	
	$.ajaxSetup({    
	headers: {'X-CSRF-TOKEN': '<?php echo csrf_token() ?>'}
	});
	$(".spMontoSaldo").html("");
	$(".spMontoSaldoCC").html(""); // add line kb-144
});
function clickhamburguesa(){
	if ( $('#app-navbar-collapse').attr('aria-expanded') != undefined ) {
			$('#app-navbar-collapse').collapse('hide');
			//$('.collapse').collapse('hide');
			$('#app-navbar-collapse').attr('aria-expanded', null);					
	} else {
			$('#app-navbar-collapse').collapse('show');
			$('#app-navbar-collapse').attr('aria-expanded', 'true');
	}
}
</script>
<div class="region region-leaderboard" style="background: #152663; color: #FFF; text-align: right;padding: 0 0;border-bottom: solid 4px #FFF;"> <?php /* kb-155 */ ?>
	<div class="region-inner clearfix">
		<div id="block-block-1" class="block block-block no-title odd first last block-count-3 block-region-leaderboard block-1">
			<div class="block-inner clearfix">  
				<div class="block-content " style="color: #FFF;text-align: right;">
					<p>
					<a href="{{ url('/faqs') }}" style="color: #FFF;text-decoration: none;font-size: 13px; font-family: Arial;font-weight:lighter;margin-right:15px">Preguntas Frecuentes</a>
					|
					<a href="{{ url('/contacto') }}" style="color: #FFF;text-decoration: none;font-size: 13px; font-family: Arial;font-weight:lighter;margin-left:15px;margin-right:15px">Contacto</a>
					</p>
				</div>
			</div>
		</div>
	</div>
</div>  
<div class="container" style="background: #ffcf17;width: 100%; height: 80px; margin-top: 10px;"> <?php /* kb-155 */ ?>
        <div class="navbar-header" style="min-height: 68px;">
            <!-- Collapsed Hamburger -->
            <button id="btn-hamburguesa" type="button" class="navbar-toggle collapsed" data-toggle="" estado="" onclick="clickhamburguesa()" data-target="#app-navbar-collapse" style="border-color:transparent !important; background-color:transparent !important;" >
                <span class="sr-only">Toggle Navigation</span>
                <span class="icon-bar" style="background-color: #152663;height:3px"></span> <?php /* kb-155 */ ?>
                <span class="icon-bar" style="background-color: #152663;height:3px"></span> <?php /* kb-155 */ ?>
                <span class="icon-bar" style="background-color: #152663;height:3px"></span> <?php /* kb-155 */ ?>
            </button>
			<a href="{{ route('inicio') }}" ><img  alt="" src="{{ url('/img/logo-correo-argentino-png.png?v2') }}" class="site-logo image-style-none imgLogoCorreo1" style="max-width: 100%;height: auto;border: 0; margin-top: 11px; margin-left: 18px;" width="180" height="48"></a>
        </div> 
      <?php
      /**********si no tiene datos fact entonces es usuario recientemnte registrado x lo que no muestra el resto de los accesos para forzar a que cargue datos adic.***********************/
	  $tienedatos = \App\Http\Controllers\datosAdicController::tieneDatos();
	  $esPadre = \App\Http\Controllers\comunesController::esUsuarioPadreSt();
	  use \App\Http\Controllers\comunesController;
	  $objCom = new comunesController();
      $re_padrews = $objCom->devolverPadreWS();
      $cpa_y_normalizacion = \App\Http\Controllers\ParametroController::getParametro('CPA_Y_NORMALIZACION');
	  if ( $tienedatos )  {
	  ?> 
        <div class="collapse navbar-collapse nomostrar "  id="app-navbar-collapse">
            <!-- Left Side Of Navbar -->
            <ul id="ul-menu-header" class="nav navbar-nav *navbar-right ulnavegacion " style="padding-top:27px;text-align:right;" >
                <li class="liNavegacion" id="lidashboardlink"><a href="javascript:void(0)"  onclick="irPanel();" class="altolinea-30" ><i class="fa fa-btn fa-home"></i> Panel</a></li> <!-- add kb-132 Panel text -->
                {{-- @permission('envios')<li class="liNavegacion" id="lienviolink"><a href="{{ url('/ck_envio') }}" class="altolinea-30" id="lnkenvio"  >Enviar</a></li>@endpermission
				@permission('envios')<li class="liNavegacion" id="lienviodepaquetesmass"><a href="{{ url('/importExport') }}" class="altolinea-30" >Carga masiva de env&iacute;os</a></li>@endpermission
				--}}    
					<li class="dropdown liNavegacion" id="lienviolink">
						<a href="#" class="dropdown-toggle  altolinea-30" data-toggle="dropdown"   aria-expanded="false">
							Envío de paquete <i class="caret"></i> 
						</a>
						<ul class="dropdown-menu dropdown-user in" role="menu">
							@permission('envios')
							<li>
								<a href="{{ url('/envio') }}"><!--i class='fa fa-cube fa-fw'></i--> Nuevo envío</a>
							</li>
							@endpermission
							@permission('importarenvios')
							<li>
								<a href="{{ url('/importExport') }}"><!--i class='fa fa-cubes fa-fw'></i--> Envío masivo</a>
							</li>
							@endpermission
						</ul>
					</li>
                    <li class="dropdown liNavegacion" id="limisenvioslink">
                        <a href="#" class="dropdown-toggle  altolinea-30" data-toggle="dropdown"   aria-expanded="false">
                            <!--i class="fa fa-list-alt fa-fw"></i--> Mis env&iacute;os <i class="caret"></i> 
                        </a>
                        <ul class="dropdown-menu dropdown-user in" role="menu">
							@permission('envios_consultas')
								<li><a href="{{ url('/listadoconsultas') }}">Consulta</a></li>
							@endpermission
							@permission('envios_operaciones')
								<li><a href="{{ url('/listadooperaciones') }}">Gesti&oacute;n de env&iacute;os</a></li>
							@endpermission
							@permission('envios_cancelados')
								<li><a href="{{ url('/listadocancelados') }}">Env&iacute;os cancelados</a></li>
							@endpermission
							@permission('envios_archivados')
								<li><a href="{{ url('/listadoenvarchivados') }}">Env&iacute;os archivados</a></li>
							@endpermission
							@permission('envios_childs')
								<?php
								if ($esPadre){
								?>
									<li>
										<a href="{{ url('/listadochilds') }}"> Envíos de usuarios</a>
									</li>
								<?php
								}
								?>
							@endpermission	
                        </ul>
                    </li>

					<li class="dropdown liNavegacion" id="liservicioslink">
						<a href="#" class="dropdown-toggle  altolinea-30" data-toggle="dropdown"   aria-expanded="false">
							Servicios + <i class="caret"></i>
						</a>
						<ul class="dropdown-menu dropdown-user in" role="menu">
							@permission('envios')
							<li>
								<a href="{{ url('/oficiosjudiciales') }}"><!--i class='fa fa-cube fa-fw'></i--> Oficios judiciales</a>
							</li>
							@if($cpa_y_normalizacion && $cpa_y_normalizacion == 'SI')
								<li>
									<a href="{{ url('/cpa_normalizacion') }}">CPA y Normalización</a>
								</li>
							@endif
							<li id="liestadisticaslink">
								<a href="{{ url('/primeros-pasos') }}" class="altolinea-30" > Integraciones</a>
							</li>
							@endpermission
						</ul>
					</li>

					@permission('user_saldo_movimientos')
					<li class="dropdown liNavegacion" onclick="getSaldo();" id="lisaldolink">
                        <a href="#" class="dropdown-toggle altolinea-30" data-toggle="dropdown" aria-expanded="false">
                             Saldo <i class="fa fa-caret-down"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-saldo in" role="menu">
							<li>
								<a href="javascript:void(0);" class="altolilnea-30"><i class='fa fa-usd fa-fw'></i><span class="spMontoSaldo" ></span> Disponible</a>
							</li>
							
							<li>
								<a href="javascript:void(0);" onclick="modalSaldo();" class="altolilnea-30"><span class="blink_me"> Recargá tu saldo </span></a>	
							</li>
							<li>					
								<a href="{{ url('/saldomovimientos') }}"  class="altolilnea-30"><span > Movimientos </span></a>							
							</li>
                        </ul>
                    </li>
					@endpermission
					<?php /* menu cta. cte. kb-144 */ ?>
					<?php if ( session("usuario_cuentacorriente_tiene", false) ) { ?>
					@permission('user_saldo_movimientos')
					<li class="dropdown liNavegacion" onclick="getSaldoCC();" id="lisaldolink2">
                        <a href="#" class="dropdown-toggle altolinea-30" data-toggle="dropdown" aria-expanded="false">
                             Cta. Cte. <i class="fa fa-caret-down"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-saldo in" role="menu">
							<li>
								<a href="javascript:void(0);" class="altolilnea-30"><i class='fa fa-usd fa-fw'></i><span class="spMontoSaldoCC" ></span> Disponible</a>
							</li>
							<li>					
								<a href="{{ url('/cuentacorriente/movimientos') }}"  class="altolilnea-30"><span > Movimientos </span></a>							
							</li>
                        </ul>
                    </li>
					@endpermission	
					<?php } /* end menu cta. cte. kb-144 */ ?>
				<!-- Authentication Links -->		
				@if (Auth::guest())
                    <li class="liNavegacion" ><a href="{{ route('login') }}"> Ingresá</a></li>
                    <li class="liNavegacion" ><a href="{{ route('register') }}"> Registrate</a></li>
                @else
                    <li class="dropdown liNavegacion" id="liusuariolink">
                        <a href="#" class="dropdown-toggle  altolinea-30" data-toggle="dropdown"   aria-expanded="false">
                            <i class="fa fa-user fa-fw"></i> {{ Auth::user()->name }} <i class="caret"></i> 
                        </a>
                        <ul id="ul-menu-usuario" class="dropdown-menu dropdown-user in pull-right" role="menu">
							@permission('edit_user')
								<li>
									<a href="{{ url('/admin/user') }}"> Mi Perfil</a>
								</li>
							@endpermission
							@permission('datosadicionales')
								<?php
								if (($esPadre) && ($re_padrews->extradata->tipoDocumento == "80")){
								?>
								<li>
									<a href="#" onclick="validarDatosAfip();">Actualizar Datos Impositivos</a>
								</li>
								<?php
								}
								?>
							@endpermission
							@permission('edit_user')
								<?php
								if ($esPadre){
								?>
									<li>
										<a href="{{ url('/addsubuser') }}"> Agregar Usuarios</a>
									</li>
								<?php
								}
								?>
							@endpermission

							<li>
								<a href="{{ url('/admin/user/c') }}"> Mis Promociones</a>
							</li>


							@permission('factura')
							<li>
								<a href="{{ url('/listadocomprobantes') }}"> Mis comprobantes</a>
							</li>
							@endpermission				


							@permission('estadisticas')
							<li id="liestadisticaslink">
								<a href="{{ url('/estadisticas') }}" class="altolinea-30" > Estadísticas</a>
							</li>
							@endpermission
							@permission('reclamos')
							<li>
								<a href="{{ url('/reclamosform') }}" > Ingresar Reclamos</a>
							</li>
							@endpermission
							@permission('auditoria')
							<li>
								<a href="{{ url('/qaudit') }}"> Auditor&iacute;a</a>
							</li>
							@endpermission
							<!--
							@permission('reporte_usuarios')
							<li>
								<a href="{{ url('/listadousuarios') }}"> Reporte de usuarios</a>
							</li>
							@endpermission
							-->
							@permission('adminpermisos')
							<li>
								<a href="{{ url('/adminpermisos') }}"> Administrar Permisos</a>								
							</li>
							@endpermission
							@permission('adminroles')
							<li>
								<a href="{{ url('/adminroles') }}"> Administrar Roles</a>								
							</li>
							@endpermission
							@permission('listado_pagos_decidir')
							<li class="divider"></li>
							<li><a href="#" style="background:#152663;color:white;"><b>Pagos</b></a></li> 								<!-- add kb-15x --> 
							<li>
								<a href="{{ url('/admin/mercadopago/consulta') }}">- MercadoPago<span class="fa arrow"></span></a>
							</li>				
							@endpermission	
							@permission('listado_pagos_decidir')
							<li class="divider"></li>
							<li>
								<a href="{{ url('/admin/spsdecidir/consulta') }}">- Decidir<span class="fa arrow"></span></a>
							</li>				
							@endpermission
							@permission('listado_pagos_decidir')
							<li class="divider"></li>																					<!-- add kb-15x --> 
							<li>																										<!-- add kb-15x --> 
								<a href="{{ url('/admin/cuentacorriente/consulta') }}">- Cta. Cte.<span class="fa arrow"></span></a>	<!-- add kb-15x --> 
							</li>																										<!-- add kb-15x --> 			
							@endpermission								
							@permission('listado_pedidos')
							<li class="divider"></li> 																					<!-- add kb-154 --> 
							<li><a href="#" style="background:#152663;color:white;"><b>Reportes</b></a></li> 							<!-- add kb-154 --> 
							<li><a href="{{ url('/admin/listadocomprobantes') }}">- Comprobantes<span class="fa arrow"></span></a></li>	<!-- add kb-15x - change ruta kb-161 --> 							
							<li class="divider"></li> 																					<!-- add kb-15x --> 							
							<li>
								<a href="{{ url('/admin/pedidos/consulta') }}">- Facturación<span class="fa arrow"></span></a>
							</li>	
							<li class="divider"></li> 																					<!-- add kb-15x --> 							
							<li>
								<a href="{{ url('/admin/envios/consulta') }}">- Productos Facturados<span class="fa arrow"></span></a>
							</li>	
							<li class="divider"></li> 
							<!-- add kb-154 --> 
							<li><a href="{{ url('/admin/pedidos/movimientos') }}">- Movimientos<span class="fa arrow"></span></a></li>	<!-- add kb-154 --> 
							<li class="divider"></li> 																					<!-- add kb-15x --> 
							<li><a href="{{ url('/admin/mercadopago/dif') }}">- Diferencias MP<span class="fa arrow"></span></a></li>	<!-- add kb-15x --> 							
							<li><hr style="margin:0px;padding:1px;background:#152663;color:#152663;" /></li>							<!-- add kb-154 --> 
							@endpermission						
							@permission('settings')
							<li class="divider"></li>
							<li>
								<a href="{{ url('/admin/configuraciones') }}"> Configuraciones<span class="fa arrow"></span></a>
							</li>
							<li>
								<a href="{{ url('/admin/version') }}"> Versión<span class="fa arrow"></span></a>
							</li>						
							@endpermission	
							{{-- @permission('newsletter')
								<li class="divider"></li>
								<li>
									<a href="{{ url('/mailing') }}"> Config. newsletter</a>
								</li>
							@endpermission 	
							@permission('novedades')		
								<li>
									<a href="{{ url('/notificaciones') }}"> Notificaciones en home</a>
								</li>	
							@endpermission	--}}
							<li class="divider"></li>
							<li>
                                <a href="{{ route('logout') }}"
                                    onclick="event.preventDefault();
                                             document.getElementById('logout-form').submit();">
                                   <!--i class="fa fa-btn fa-sign-out fa-fw"></i--> Cerrar sesión
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    {{ csrf_field() }}
                                </form>
                            </li>	
                        </ul>
                    </li>
                @endif
            </ul>
			 <!-- Right Side Of Navbar -->
        </div>
      <?php
		} else {
      ?>
			<div id="div-boton-volver" style="">
						@if ( Auth::guest() )
							<button class="btn btn-wel btn-rayita-abajo" id="btnVolverHeader" href="{{ url('/logout') }}"
								onclick="event.preventDefault();
										 document.getElementById('logout-form').submit();">
								Volver 
							</button>
							
							<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
								{{ csrf_field() }}
							</form>
						@else
							<button class="btn btn-wel btn-rayita-abajo" id="btnVolverHeader" href="{{ url('/logout') }}"
								onclick="event.preventDefault();
										 document.getElementById('logout-form').submit();">
								Volver 
							</button>
							
							<button class="btn btn-wel btn-rayita-abajo" onclick="window.location.href='{{ route('logout') }}'">
							   <!--i class="fa fa-btn fa-sign-out fa-fw"></i--> Cerrar sesión
							</button>
						@endif
			</div>
		<?php 
		}
		?>		
</div>
@if (!Auth::guest())
<!-- TPL Saldo! -->
<?php
	 $saldo = new \App\Http\Controllers\SaldoController();
	 echo  $saldo->modalSaldo();
?>
@endif
<?php /* @if ( Session::flush() ) Limpio. @endif */ ?>
<div id="mensaje_mantenimiento" class="container" style="display:none;font-weight:normal;width:100%;z-index:7000;float:left;position:absolute;padding:12px;background:crimson;color:white;border-top:4px solid #152663;border-bottom:4px solid #ffcf17;">
	<strong>AVISO</strong>
	@if (!Auth::guest())
		<br><br>El sitio se va a encontrar en unos minutos en mantenimiento, por favor termine de realizar las tareas y cierre la sesión gracias. 
	@else
		<br><br>El sitio se va a encontrar por unos minutos en mantenimiento, aguarde al que el mismo se reestablezca.
	@endif  
	<br/>
	<br/>
	<a class="btn btn-wel" style="font-weight:bold;background:#ffcf17;color:#152663;" href="#" onclick="$('#mensaje_mantenimiento').hide()";>Cerrar Mensaje</a>
</div>
