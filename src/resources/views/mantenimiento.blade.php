<!DOCTYPE html>
<html>
	<head>
	  <meta content="text/html; charset=UTF-8" http-equiv="content-type">
	  <meta http-equiv="X-UA-Compatible" content="IE=edge">
	  <meta name="viewport" content="width=device-width, initial-scale=1">
	  <meta name="description" content="">
	  <title>Correo Argentino | Empresas</title>
	  <link rel="shortcut icon" href="{{ asset('img/favicon.png') }}" type="image/x-icon">

	  <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
	  <link rel="stylesheet" href="{{ asset('inicio/css/new_home.css') }}">
	</head>

	<body>
		<div id="div-barra-principal"  >
			<a href="{{ route('inicio') }}">
				<img id="img-logo-principal" alt="" src="{{ asset('inicio/imgs/logo-correo-argentino-png.png') }}" class="site-logo image-style-none imgLogoCorreo1" height="48" width="180">
			</a>
		</div>
		<div class="jumbotron  primero" >
			<div class="texto-home">
				{{-- <img src="{{ asset('inicio/imgs/logo_paqar-03.svg') }}" width="400" height="auto" style="margin:20px 0px">
				<h2>
					<p>Todo lo que vendes</p>
					<p>en tu negocio, 
						<i>llega</i>
					</p>
				</h2 > --}}

				<span>
					<b class="yellow"> ¡Hola!</b>
					<br>
					<p>Estamos trabajando para mejorar tu experiencia en MiCorreo.
						<br/>Por eso el servicio será interrumpido entre las 
						<br/>07:00hs y las 09:00hs, luego estaremos en línea
						<br/>nuevamente.
						<br>
						
					</p>
					<p class="yellow">Equipo MiCorreo</p>
				</span>
			</div>
		</div>
	</body>
</html>
