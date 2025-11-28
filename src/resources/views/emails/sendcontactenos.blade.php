<h2>Una persona desea realizar un reclamo</h2><br>
<h2>Datos del remitente</h2><br>
	<p>Raz&oacute;n social / nombre completo: {{ $hash["nombre"] }}</p>
	<p>CUIT / CUIL: {{ $hash["documento"] }}</p>
	<p>Domicilio: {{ $hash["calle"] }}</p>
	<p>Localidad: {{ $hash["localidad"] }}</p>
	<p>C&oacute;digo postal: {{ $hash["cp"] }}</p>
	<p>Provincia: {{ $hash["provincia"] }}</p>
	<p>Correo electr&oacute;nico: {{ $hash["email"] }}</p>
	<p>Tel&eacute;fono: {{ $hash["telefono"] }}</p>	
<h2>Datos del destinatario</h2><br>
	<p>Nombre: {{ $hash["nombre_des"] }}</p>
	<p>Domicilio: {{ $hash["calle_des"] }}</p>
	<p>Localidad: {{ $hash["destino_localidad"] }}</p>
	<p>C&oacute;digo postal: {{ $hash["destino_cp"] }}</p>
	<p>Provincia: {{ $hash["destino_provincia"] }}</p>
<h2>Datos del servicio</h2><br>
	<p>TN: {{ $hash["tn"] }}</p>
	<p>Importe abonado: {{ $hash["importe"] }}</p>
	<p>Valor del contenido: {{ $hash["valor"] }}</p>
	<p>Descripci&oacute;n del contenido: {{ $hash["detalle"] }}</p>
	<p>Asunto: {{ $hash["asunto"] }}</p>
	<p>Tipo de Producto: {{ $hash["tipo_Producto"] }}</p>
	<p>Descripci&oacute;n: {{ $hash["descripcion"] }}</p>
<br>
Enviado desde <a href={{ url('/') }} title="wcp">Web Portal Customer / Form de reclamos</a> 