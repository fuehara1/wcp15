<h2>Te damos la bienvenida {{   $user->name  }}! </h2>
 
<h1>Realiza click en el siguiente enlace para iniciar sesi&oacute;n</h1>

<a href="{{ url('/') }}/login" title="Login"> Iniciar sesi&oacute;n </a>  
 
o Copiar y pegar la siguiente URL en el navegador:&nbsp;&nbsp; {{ url('/') }}/login
<br/>
Su contrase&ntilde;a:&nbsp;&nbsp;<strong>{{$pwd}}</strong><br/>
<p>Esperemos que nuestra aplicaci&oacute;n te sea de gran utilidad!</p>
Enviado autom&aacute;ticamente desde <a href={{ url('/') }} title="wcp">Web Portal Customer</a> 
