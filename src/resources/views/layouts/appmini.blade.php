<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    
	<link href="{{ url('/front/css/bootstrap.css') }}" rel="stylesheet" type="text/css" media="all" />
	<link rel="stylesheet" href="{{ url('/front/css/style.css') }}" type="text/css" media="all" />
	<link rel="stylesheet" href="{{ url('/front/css/flexslider.css') }}" type="text/css" media="all" />
	<link rel="stylesheet" href="{{ url('/front/css/lightbox.css') }}">
	<link rel="shortcut icon" href="{{ asset('inicio/logonuevocorreoanim.gif') }}">
    
	
	<link rel="stylesheet" href="{{ url('/css/extras.css') }}" type="text/css" media="all" />
	<link rel="stylesheet" href="{{ url('/css/custom.css') }}" type="text/css" media="all" />
	<link rel="stylesheet" href="{{ url('/inicio/css/footer.css') }}" type="text/css" media="all" />
		
	<link rel="stylesheet" href="{{ url('/front/css/font-awesome.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ url('/backend/css/font-awesome.min.css') }}" type="text/css" media="all" />

	<script src="{{ url('/front/js/jquery-1.11.1.min.js') }}"></script>
	<script src="{{ url('/front/js/bootstrap.js') }}"></script>	
	<script src="{{ url('/js/validate.js') }}"></script>

<script type="text/javascript" src="/js/favicon_chrome.js"></script>

<script>
function clickhamburguesa(){
	if ( $('#app-navbar-collapse').css('display') == 'inline' ) {
			//$('.collapse').collapse('hide');
			$('#app-navbar-collapse').css('display', 'none');					
	} else {
			//$('#app-navbar-collapse').collapse('show')
			$('#app-navbar-collapse').css('display', 'inline');
	}
}
</script>

</head>
<body class="bodyApp" style="background-color:#fff !important;">
	@include('templates.google_GTM_body') 
    <div id="container">
        <div class="region region-leaderboard" style="background: #152663; color: #FFF; text-align: right;padding: 0 0;border-bottom: solid 4px #FFF;height: 39px;"> <?php /* kb-155 */ ?>
			<div class="region-inner clearfix">
				<div id="block-block-1" class="block block-block no-title odd first last block-count-3 block-region-leaderboard block-1">
					<div class="block-inner clearfix">  
						<div class="block-content " style="color: #FFF;text-align: right;">
							<p>
													
								<a href="{{ url('/faqs') }}" style="color: #FFF;text-decoration: none;font-size: 13px; font-family: 'Cabin Condensed', sans-serif;font-weight:lighter;margin-right:20%">Preguntas Frecuentes</a></p>
						</div>
					</div>
				</div>
			</div>
		</div>
		  
		<div class="container" style="background: #ffcf17;width:100%;">
				<div class="navbar-header" style="min-height: 68px;">
					<!-- Collapsed Hamburger -->
					<button type="button" class="navbar-toggle collapsed" data-toggle="" estado="" onclick="clickhamburguesa()" data-target="#app-navbar-collapse" style="border-color:transparent !important; background-color:transparent !important;" >
						<span class="sr-only">Toggle Navigation</span>
						<span class="icon-bar" style="background-color: #152663;height:3px"></span> <?php /* kb-155 */ ?>
						<span class="icon-bar" style="background-color: #152663;height:3px"></span> <?php /* kb-155 */ ?>
						<span class="icon-bar" style="background-color: #152663;height:3px"></span> <?php /* kb-155 */ ?>
					</button>
					
					
					<a href="{{ route('dashboard') }}" ><img alt="" src="{{ url('/img/logo-correo-argentino-png.png') }}" class="site-logo image-style-none imgLogoCorreo1" style="max-width: 100%;height: auto;border: 0;margin-top: 12px;margin-left: 20%;" width="180" height="48"></a>

					<!--img class="site-logo image-style-none imgLogoCorreo1" typeof="foaf:Image" src="{{ url('/inicio/logooficialweb.png') }}" alt="Correo Argentino" /-->		
					<!-- Branding Image -->
					<!--span class="wcptitulo">
						<a class="navbar-brand altolinea-30" href="{{ url('/app') }}"> 
							{{ config('app.name', 'Laravel') }}
						</a>
					</span-->
				</div> 
			  <?php
			  /**********si no tiene datos fact entonces es usuario recientemnte registrado x lo que no muestra el resto de los accesos para forzar a que cargue datos adic.***********************/
			  $tienedatos = \App\Http\Controllers\datosAdicController::tieneDatos() ;
			  $esPadre = \App\Http\Controllers\comunesController::esUsuarioPadreSt() ;

			  if ( $tienedatos )  {
			  ?> 
				<div class="collapse navbar-collapse" id="app-navbar-collapse">
					<!-- Left Side Of Navbar -->
					<!--ul class="nav navbar-nav ulnavegacion">
						@permission('dashboard')<li class="liNavegacion" id="lidashboardlink"><a href="javascript:void(0)"  onclick="	irPanel();" class="altolinea-30" ><i class="fa fa-btn fa-tachometer"></i> Panel de control</a></li>@endpermission
						 {{-- @permission('dashboard')<li class="liNavegacion" id="lidashboardlink"><a href="javascript:void(0)"  onclick="	irEstadisticas();" class="altolinea-30" ><i class="fa fa-btn fa-bar-chart"></i> Estadísticas</a></li>@endpermission --}}
						@permission('envios')<li class="liNavegacion"  id="lienviolink"><a href="{{ url('/ck_envio') }}" class="altolinea-30" id="lnkenvio"  ><img id="imgcajita" src="{{ url('/img/cajitaenvio.gif') }}" width="22" >Envíos</a></li>@endpermission
					</ul-->
					<ul class="nav navbar-nav navbar-right ulnavegacion" style="padding-top:6px;padding-right:6px;">
		 
						@if (Auth::guest())
							<li class="liNavegacion" ><a href="{{ route('login') }}"><!--i class="fa fa-sing-in"></i--> Ingresá</a></li>
							<li class="liNavegacion" ><a href="{{ route('register') }}"><!--i class="fa fa-user-plus fa-fw"></i--> Registrate</a></li>
						@else
							<li class="dropdown liNavegacion">
								<a href="#" class="dropdown-toggle  altolinea-30" data-toggle="dropdown"   aria-expanded="false">
									<i class="fa fa-user fa-fw"></i> {{ Auth::user()->name }} <i class="caret"></i> 
								</a>
								<ul class="dropdown-menu dropdown-user in" role="menu">
		
									<li class="divider"></li>
									<li>
										<a href="{{ route('logout') }}"
											onclick="event.preventDefault();
													 document.getElementById('logout-form').submit();">
										    Logout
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
						<div style="float: right; margin-top: 10px;">
							
							<button class="btn btn-wel" href="{{ url('/logout') }}"
													onclick="event.preventDefault();
															 document.getElementById('logout-form').submit();">
															Salir 
												</button>
							
							
										<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
											{{ csrf_field() }}
										</form>
						</div>
				<?php 
				}
				?>
				

		</div>

		<div id="page-wrapper" class="fondo-2">
			@yield('content')
        </div>
    </div>
    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}"></script>
      
    @include('templates.footer') 
	<link rel="stylesheet" href="{{ url('/css/app.css') }}" type="text/css" media="all" />
	<link rel="stylesheet" type="text/css" href="/css/bootstrap-arrow-buttons.css">
</body>
</html>