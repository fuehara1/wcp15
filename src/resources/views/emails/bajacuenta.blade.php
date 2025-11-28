<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta content="text/html; charset=UTF-8" http-equiv="content-type">
	<style type="text/css">
		#contenedorMail {
			background-repeat: no-repeat;
			margin: 0 auto;
			width: 671px;
		}
		#contenedor {
			text-align: center;
			font-family: "Arial", "Helvetica", "sans-serif";
		}
		body {
			font-family: "Arial", "Helvetica", "sans-serif";
			background-color: #ffffff;
			color: #555555;
		}
		p {
			margin: 6px 0;
			font-size: 16px;
		}
		h2 {
			color: #254888;
			margin-bottom: 10px;
			font-size: 20px;
		}
		a {
			color: #254888;
			text-decoration: none;
			font-weight: bold;
		}
	</style>
	<title>Solicitud de baja de cuenta</title>
</head>
<body>
	<div id="contenedor">
		<div id="contenedorMail" style="background-repeat: no-repeat; margin: 0 auto; width: 671px; text-align: center;">
			
			<div style="text-align: left; background-color: #ffcf17; height: 67px; border: #ffcf17 solid;">
				<img style="width: 115px; height: 30px; margin-left: 11px; margin-top: 19px;" alt="Correo Argentino" src="{{ url('/img/logo-correo-argentino-email.png?v2') }}">
			</div>

			<div style="text-align: center; margin-top: 60px; color: #254888; font-size: 32px; font-weight: bold;">
				Solicitud de baja MiCorreo
			</div>

			<div style="margin-top: 10px; font-size: 18px; color: #555555;">
				Este usuario ha solicitado la baja de su cuenta a través del portal web.
			</div>

			<div style="text-align: left; margin: 40px auto 0 auto; width: 80%; font-size: 16px;">
				<h2>Datos del remitente</h2>
				<p><strong>Razón social / Nombre completo:</strong> {{ $hash["nombre"] }}</p>
				<p><strong>Número de cuenta:</strong> {{ $hash["nroCliente"] }}</p>
				<p><strong>CUIT / CUIL:</strong> {{ $hash["documento"] }}</p>
				<p><strong>Correo electrónico:</strong> {{ $hash["email"] }}</p>
				<p><strong>Domicilio:</strong> {{ $hash["calle"] }}</p>
				<p><strong>Localidad:</strong> {{ $hash["localidad"] }}</p>
				<p><strong>Código postal:</strong> {{ $hash["cp"] }}</p>
				<p><strong>Provincia:</strong> {{ $hash["provincia"] }}</p>
			</div>

			<div style="margin-top: 40px; font-size: 14px; color: #777;">
				Enviado desde <a href="{{ url('/') }}" title="Web Portal Customer">Web Portal Customer / Botón de baja</a>
			</div>

			<div style="margin-top: 40px;">
				<img alt="" src="{{ url('./img/ilustracionmail.jpeg') }}">
			</div>
			
			<br><br>
		</div>
	</div>
</body>
</html>
