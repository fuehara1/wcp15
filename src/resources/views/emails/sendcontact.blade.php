<h2>{{ $nombre  }} desea contactarse</h2>
<p>Correo electr&oacute;nico: {{ $email }}</p>
<p>Tel&eacute;fono: {{ $telefono }}</p>
<p>Direcci&oacute;n: {{ $calle }}</p>
<p>Localidad: {{ $localidad }}</p>
<p>C&oacute;digo postal: {{ $cp }}</p>
<p>Provincia: {{ $provincia }}</p>
<p>Tipo de documento: {{ $tipo_documento }}</p>
<p>Documento: {{ $documento }}</p>
<p>Asunto: {{ $asunto }}</p>
<p>Descripci&oacute;n del problema: {{ $mensaje }}</p>
Enviado desde <a href={{ url('/contacto') }} title="wcp">Web Portal Customer / Form de contacto</a> 