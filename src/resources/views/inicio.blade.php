<!DOCTYPE html>
<html>
<head>
	<meta content="text/html; charset=UTF-8" http-equiv="content-type">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	@if (!preg_match($_SERVER['APP_REGEX'] ,url("")))
	<meta name="robots" content="noindex, nofollow">
	<meta name="robots" content="index, noarchive">
	@endif
	<meta name="description" content="">
	<title>Correo Argentino | Empresas</title>
	<link rel="shortcut icon" href="{{ asset('img/favicon.png') }}" type="image/x-icon">

	<link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
	<script src="{{ asset('js/jquery-3.2.1.min.js') }}"></script>
	<script src="{{ asset('js/bootstrap.min.js') }}"></script>
	<script src="{{ asset('js/utilidades.js') }}" async=""></script>
	<script src="{{ asset('inicio/js/inicio.js') }}"></script>
	<link rel="stylesheet" href="{{ asset('inicio/css/new_home.css') }}">
	<!-- Global site tag (gtag.js) - Google Analytics -->
	<link rel="stylesheet" href="{{ url('/inicio/css/footer.css') }}" type="text/css" media="all" />
	@if (preg_match($_SERVER['APP_REGEX'] ,url("")))
	@include('templates.google_analitycs')
	
	<!-- Google Tag Manager -->
	<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
	new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
	j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
	'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
	})(window,document,'script','dataLayer','GTM-5DJHRTT');
	</script>
	<!-- End Google Tag Manager -->
	@endif
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
	<script type="text/javascript">
		$(document).ready(function() {
			$('ul li:has(ul)').hover(function(e) {
						$(this).find('ul').css({display: "block"});
					},
					function(e) {
						$(this).find('ul').css({display: "none"});
					});
		});
	</script>


	<style>



	ul.menu {
	float:right;
	display:flex;
	margin-top: 38px;
	list-style-type:none;
	}
	.menu li {
	font-size: 14px;
	line-height: 1.6;
	position:relative;
	float:left;
	padding: 0px;

	}
	.menu li a {
	color: #000;
	padding: 10px 14px;
	text-decoration:none;
	border-radius: 5px;
	}
	.menu li a:hover {
	background: #152663;
	color: white;
	}
	.menu li ul {
	display:none;
	position:absolute;
	top:20px;
	width: 200px;
	background-color: #ffffff;
	padding:0;
	list-style-type:none;
	z-index: 1 !important;
	}
	.menu li ul li {
	width: 250px;
	border-top:none;
	padding: 10px 20px;
	z-index: 999999 !important;
	}

	.menu li ul li a {
	width: 240px;
	margin: 0;
	padding:10px 14px;
	}
	.menu li ul li a:hover {
	width: 240px;
	margin: 0;
	color: #fff;

	}
	</style>

</head>
<body>
	@if (preg_match($_SERVER['APP_REGEX'] ,url("")))
	<!-- Google Tag Manager (noscript) -->
	<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5DJHRTT" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
	<!-- End Google Tag Manager (noscript) -->
	@endif
	<div id="openModal" class="modalDialog" style="">
		<div id="fondoModal"> <a href="#" title="Cerrar la ayuda" class="cerrar">X</a>
			<div id="contenido-modal" style="visibility:hidden;display:none"> </div>
			<div id="browserdiv" style="visibility:hidden;display:none; display:none ">
				<p><b>Aprovech&aacute; al m&aacute;ximo este servicio</b></p>
				<p>Para una mejor experiencia de navegabilidad del sitio recomendamos
					el uso de alguno de los siguiente navegadores web:<br>
					<br>
					· Firefox 55 o superior.<br>
					· Google Chrome versiones 53 o superior.<br>
					· Opera versi&oacute;n 49 o superior.<br>
					· Edge ≥ 12<br>
					· Safari 11 o superior.<br>
				</p>
			</div>
		</div>
	</div>
	<svg style="position: absolute; width: 0; height: 0; overflow: hidden" version="1.1" xmlns="http://www.w3.org/2000/svg" xlink="http://www.w3.org/1999/xlink">
		<symbol viewBox="0 -256 1792 1792" id="icono-user">
			<g transform="matrix(1,0,0,-1,197.42373,1300.6102)">
				<path d="M 1408,131 Q 1408,11 1335,-58.5 1262,-128 1141,-128 H 267 Q 146,-128 73,-58.5 0,11 0,131 0,184 3.5,234.5 7,285 17.5,343.5 28,402 44,452 q 16,50 43,97.5 27,47.5 62,81 35,33.5 85.5,53.5 50.5,20 111.5,20 9,0 42,-21.5 33,-21.5 74.5,-48 41.5,-26.5 108,-48 Q 637,565 704,565 q 67,0 133.5,21.5 66.5,21.5 108,48 41.5,26.5 74.5,48 33,21.5 42,21.5 61,0 111.5,-20 50.5,-20 85.5,-53.5 35,-33.5 62,-81 27,-47.5 43,-97.5 16,-50 26.5,-108.5 10.5,-58.5 14,-109 Q 1408,184 1408,131 z m -320,893 Q 1088,865 975.5,752.5 863,640 704,640 545,640 432.5,752.5 320,865 320,1024 320,1183 432.5,1295.5 545,1408 704,1408 863,1408 975.5,1295.5 1088,1183 1088,1024 z"></path>
			</g>
		</symbol>
	</svg>
	<div id="div-barra-principal">
		<a href="{{ route('dashboard') }}">
			<img id="img-logo-principal" alt="" src="{{ asset('inicio/imgs/logo-correo-argentino-png.png') }}" class="site-logo image-style-none imgLogoCorreo1" height="48" width="180">
		</a>	
		<div class="menuContenedor">
			<div class="menu" >
				<ul class="menu">
					<span style="font-weight: bold;">
					@if (Auth::user())
						<?php $user = Auth::user(); ?>
						<li ><a href="{{ route('dashboard') }}">{{$user->name}}</a></li>
					@else
						<li ><a href="javascript:void(0)"   onclick="window.location.href=&#39;login&#39;;">Ingresá</a></li>
						<li>	<span class="separador">|</span></li>
						<li><a href="javascript:void(0)"
						onclick="window.location.href=&#39;register&#39;;">Registrate</a></li>
						<li>	<span class="separador">|</span></li>
					@endif
						
					<li><a href="#">Servicios +</a>
						<ul>
							<li><a href="javascript:void(0)"
								onclick="window.location.href=&#39;puntopaqar&#39;;">Punto Paq.ar</a></li>
							<li><a href="#cuarto">Generador de rotulos</a></li>
						</ul>
					</li>
					<li>	<span class="separador">|</span></li>

					<li ><a href="{{ url('/primeros-pasos') }}">Integraciones</a></li>
					
					</span>
						<li><a href="javascript:void(0)"
							onclick="window.location.href=&#39;faqs&#39;;">Preguntas Frecuentes</a></li>
					<span class="separador">|</span>
						<li><a href="javascript:void(0)"
							onclick="window.location.href=&#39;contacto&#39;;">Contacto</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</li>

				</ul>
			</div>
		</div>
	</div>

<div class="fondo-azul" >
		<div class="contenedor-fondo-azul" >
			<!-- <img src="{{ asset('inicio/imgs/logo_paqar-02.svg') }}" style="margin:20px 0px"> -->
			<img src="{{ asset('inicio/imgs/mandate.png') }}" width="350" style="margin:0px;">
            <h2>
				<!-- <p>Todo lo que vendes</p>
						<p>en tu negocio, 
							<i>llega</i>
						</p> 
					</h2 >
				<p> -->
				<p><b style="font-style: italic;">Mandate seguro</b></p>
				<p><b style="font-style: italic;">con <img src="{{ asset('inicio/imgs/logo_paqar-03.svg') }}" width="150" height="auto" style="margin:0px;"></b></p>
				<p><b style="font-style: italic;">y potencia tu</b></p>
				<p><b style="font-style: italic;">e-commerce.</b></p>

			</h2 >
			<button onclick="window.location.href='register';" class="btnIngresarLeft" id="btnIngresar">Registrarme</button>
			<!-- <button onclick="window.location.href='register';" class="btnIngresarLeft" id="btnIngresar">Registrate</button> -->
						</b>
						<div class="ima-scroll_fondo_azul">
							<a href="#segundo">
								<img src="{{ asset('inicio/imgs/scroll-icon-03.svg') }}">
							</a>
						</div>
		</div>
</div>
<div class="jumbotron  primero" >
		<div class="texto-home">
			<!-- <img src="{{ asset('inicio/imgs/logo_paqar-03.svg') }}" width="400" height="auto" style="margin:20px 0px"> -->
			<img src="{{ asset('inicio/imgs/mandate.png') }}" width="550" height="auto" style="margin-left:-60px">
			<h2>
				<!-- <p>Todo lo que vendes</p>
				<p>en tu negocio, 
					<i>llega</i>
				</p> -->
				<p><b style="font-style: italic;">Mandate seguro</b></p>
				<p><b style="font-style: italic;">con <img src="{{ asset('inicio/imgs/logo_paqar-03.svg') }}" width="150" height="auto" style="margin:0px;"></b></p>
				<p><b style="font-style: italic;">y potencia tu</b></p>
				<p><b style="font-style: italic;">e-commerce.</b></p>

			</h2 >
		
	
				<p>
				<!-- <button onclick="window.location.href='register';" class="btnIngresarLeft" id="btnIngresar">	Registrarme -->
				<button onclick="window.location.href='register';" class="btnIngresarLeft" id="btnIngresar">Registrate</button>
				</b>  	 
			<div class="ima-scroll">
				<a href="#segundo">
					<img src="{{ asset('inicio/imgs/scroll-icon-03.svg') }}">
				</a>
			</div>
		</div>
</div>
<div id="segundo-skew"></div>
<div  class="container-segundo" >
	<div id="segundo">
		<div class="segundo-contenedor" >
			<h2 style="color:#152663;" >Paq.ar se integra a tu proceso de venta online
			resolviendo la logística del comercio electrónico.</h2 >
			<span>Lanzamos un nuevo servicio para empresas que potenciará tus ventas. 
			<p>Ingresá a MiCorreo y gestioná el envío de tus paquetes cuando quieras y 
			desde donde quieras.</p></span> 
			<div class="ima-scroll-2">
				<a href="#tercero">
					<img src="{{ asset('inicio/imgs/scroll-icon-02.svg') }}">
				</a>
			</div>
		</div>
	</div>
	<div class="icono-monitor"></div>
	<div class="container-fluid" id="tercero" >
		<h2 style="color:#152663;margin-left:45px">Diferenciales y beneficios</h2> 		
		<div class="row" style="margin-left: 30px;">
			<div class="col-md-12" >
				<div class="row"  style="margin-right: 0px;">
					<div class="col-md-6" style="margin-bottom:30px">
						<div class="row" style="margin-right: 0px;">
							<div class="col-md-2 tercero-logos" style="">	
							  <img width=95 src="{{ asset('inicio/imgs/icons-04.svg') }}">
							</div>
							<div class="col-md-10 tercero-texto" style="">	
							  <h3 style="color:#152663">Ventas sin distancias</h3>
								<span>
								Para despachar y entregar tus paquetes podés elegir entre más de 1700 puntos de Correo habilitados.
								<p>Además, te ofrecemos la posibilidad de llegar a cualquier domicilio en todo el país.</p>
								</span>
							</div>
						</div>	
					</div>
					<div class="col-md-6" style="margin-bottom:30px">
						<div class="row" style="margin-right: 0px;">
							<div class="col-md-2 tercero-logos">
							  <img width=95 src="{{ asset('inicio/imgs/icons-05.svg') }}">
							</div>
							<div class="col-md-10 tercero-texto" >	
							  <h3 style="color:#152663">Gestión de simplicidad de envíos</h3>
							  <span>
							  <p>Procesos de envío y de preparación de pedidos simples y dinámicos. Consulta el estado de todos tus paquetes desde un solo lugar.</p>
							  </span>
							</div>
						</div>	
					</div>
				</div>
				<div class="row" style="margin-right: 0px;" > 
					<div class="col-md-6" style="margin-bottom:30px">
						<div class="row" style="margin-right: 0px;">
							<div class="col-md-2 tercero-logos">
							  <img width=95 src="{{ asset('inicio/imgs/icons-06.svg') }}">
							</div>
							<div class="col-md-10 tercero-texto" >	
							  <h3 style="color:#152663">Información online 7x24</h3>
								<span>
								<p>Novedades online de la pieza en todo momento, desde que salen de destino hasta que llegan al comprador.</p>
								</span>
							</div>
						</div>
					</div>
					<div class="col-md-6" style="margin-bottom:30px">
						<div class="row" style="margin-right: 0px;">
							<div class="col-md-2 tercero-logos">
							  <img width=95 src="{{ asset('inicio/imgs/icons-07.svg') }}">
							</div>
							<div class="col-md-10 tercero-texto">	
							  <h3 style="color:#152663">Atención personalizada</h3>
							  <span>
							  <p>Comunicate con nuestro centro de contacto especializado.</p>
							  </span>	
							</div>
						</div>	
					</div>	
				</div>	
			</div>	 
		</div>
		<h2 id="cuarto" style="color:#152663;margin-left:45px">Servicios +</h2> 		
		 <div class="row" style="margin-left: 30px;">
			<div class="col-md-12" >
				<div class="row" style="margin-right: 0px;">
					<div class="col-md-6" style="margin-bottom:60px">
						<div class="row" style="margin-right: 0px;">
							<div class="col-md-2 tercero-logos" style="">
							  <img width=95 src="{{ asset('inicio/imgs/icons-08.svg') }}">
							</div>
							<div class="col-md-10 tercero-texto" style="">	
							  <h3 style="color:#152663">Generador de rótulos</h3>
								<span>
								Confeccioná de manera rápida y simple el rotulo de tu envío.
								</span>
								<p><button onclick="window.location.href='regisadic';" class="btnIngresarRight" id="btnIngresar">Generar rótulos</button>	</b>
							</div>
						</div>	
					</div>
				</div>	
			</div>	
		</div> 
	</div>
</div>
<!-- <div class="agregado_footer"> -->
	{{--@include('templates.footer') --}}
<!-- </div> -->
<!-- modal generico add kb-132-->
<div class="modal " id="myModalGenerico" role="dialog" data-backdrop="static" >
	<div class="modal-dialog modal-lg">
		<div class="modal-content" style="border:4px solid white;">
			<div class="modal-header">
			  <button type="button" class="close" data-dismiss="modal" style="color:#FFC300;" onclick="$('#myModalGenerico').hide();">&times;</button>
			</div>
			<div class="modal-body p-0" id="mensajeModalBodyGen"></div>
		</div>
	</div>
</div>
<!-- end modal generico -->
<script src="{{ asset('inicio/assets/tether/tether.min.js') }}"></script>
<script src="{{ asset('inicio/animfondo.js') }}"></script>
<script src="{{ asset('inicio/js/front.js') }}"></script>
<script>
$('a[href*="#"]')
  .not('[href="#"]')
  .not('[href="#0"]')
  .click(function(event) {
    if (
      location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') 
      && 
      location.hostname == this.hostname
    ) {
      var target = $(this.hash);
      target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
      if (target.length) {
        event.preventDefault();
        $('html, body').animate({
          scrollTop: target.offset().top
        }, 1000, function() {
          var $target = $(target);
          $target.focus();
          if ($target.is(":focus")) { 
            return false;
          } else {
            $target.attr('tabindex','-1'); 
            $target.focus(); 
          };
        });
      }
    }
  });

// add fn kb-132
function loadBannerQuedateEnCasa() {
	setTimeout(function(){
		var body = '<div class="row">';
		body += '		<div class="col col-sm-12"><img style="width:100%;" src="img/banner-index-quedanteencasa.jpg" /></div>';
		body += '	</div>';			
		$('#myModalGenerico .modal-body').html('<div class="container-fluid p-0">'+body+'</div>');			
		$('#myModalGenerico').show();
	}, 1000);
}
</script>

@include('chatbot')

</body>
</html>
