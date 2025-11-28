<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<!--
jroclaw -> 15/12/20 -> kb-191 - mensaje cuando remitente elije PUDO
-->
<html xmlns="http://www.w3.org/1999/xhtml">
  <head>
    <meta content="text/html; charset=UTF-8" http-equiv="content-type">
    <style type="text/css">
#asdf {
  background-repeat: no-repeat;
  margin-top: 0px;
  margin-right: auto;
  margin-bottom: 0px;
  margin-left: auto;
  width: 671px;
}

#contenedor {
  text-align: center;
}

body {
  font-family: "Arial", "Helvetica", "sans-serif";
}

div {
}

</style>
    <title>[SUBJECT]</title>

  </head>
  <body>
    <div id="contenedor" style="  text-align: center; font-family: 'Arial', 'Helvetica', 'sans-serif';">
      <div id="asdf" style="background-repeat: no-repeat;  margin-top: 0px;  margin-right: auto;  margin-bottom: 0px;  margin-left: auto;  width: 671px;text-align: center; height: 620px; ">
        <div style="text-align: left; background-color: #ffcf17; height: 67px; border: #ffcf17; border-style: solid;"> <!-- kb-155 -->
          <img style="width: 115px; height: 30px; margin-left: 11px; margin-top: 19px; "  alt="" src="{{ url('/img/logo-correo-argentino-email.png?v2') }}  "></div>
        <div style="text-align: center; margin-top: 62px; color: #254888; font-size: 44px;">¡
        <?php if (date('H')> 3 and date('H')<=12) echo 'Buen día'; ?>
		<?php if (date('H')>12 and date('H')<=19) echo 'Buenas tardes'; ?>
		<?php if (date('H')>19 and date('H')< 23) echo 'Buenas noches' ; ?>
		<?php if (date('H')>=0 and date('H')<=3 ) echo 'Buenas noches' ; ?>
          {{ $name }}!
          </div>
        <div style="margin-top: 7px; font-size: 18px; color: #555555;font-family: 'Arial', 'Helvetica', 'sans-serif';">
				El pago se realizó con éxito.
        
        		
				<p style="font-size:0.8em;">Integracion: {!! $cliGrupo !!} - N° Integracion: {!! $idPedidoPaqueteCliente !!}</p>
				<p style="font-size:0.8em;">{!! $msg1 !!}</p>
				<span style="font-size:0.8em;">{!! $msg2 !!}</span>
				
        
         
         </div>
		  <?php 
		  // kb-191 - mensaje cuando remitente elije PUDO
		  if($pudo){ ?>
			  <div style="margin-top: 7px; font-size: 14px; color: #555555;font-family: 'Arial', 'Helvetica', 'sans-serif';text-align: justify;margin-top: 50px">
				  <b>Te dejamos una breve guía para que puedas despachar exitosamente tus paquetes:</br></b> 
					<ol>
						<li>Imprimí el rótulo del envío y pegalo en el paquete de forma prolija.</li>
						<ul>
							<li> Tus envíos deben contar con su rótulo correspondiente, de lo contrario serán <b>rechazados.</b></li>
						</ul>
						<li>Acercate al locker seleccionado.</li>
						<ul>
							<li><b>No te olvides que tenes 24hs para depositar tus envíos en el Locker seleccionado</b></br></li>
						</ul>
						<li>Para comenzar podés:</li>
						<ol type="a" >
							<li>Escanear el código de barras(TN) impreso en el rótulo.</li>
							<li>Podés ingresarlo de forma manual en la pantalla.</br></li>
						</ol>
						<li>Depositá el paquete en el box, donde se abrió la puerta.</br></li>
						<ul>
							<li> Ingresa solo 1(un) envío en cada box.</br></li>
						</ul>
						<li>Cerrá la puerta del box.</li>
					</ol>
				  </br>
					<b>Tené en cuenta las siguientes observaciones:</b>
				  <ul>
					<li>En caso de no poder realizar el envío desde el locker seleccionado, podés acercarte a cualquier punto de admisión habilitado (Punto E-Commerce).</li>
					<li><b>NO</b> dejes tu paquete en poder de terceros.</li>
				  </ul>
			 </div>
		<?php }
		  // kb-191 - mensaje cuando remitente elije PUDO
		?>
        <div style="font-family: 'Arial', 'Helvetica', 'sans-serif';margin-top: 22px; font-size: 18px; font-weight: bold; color: #555555;">
			¡Muchas gracias!
			</div>
        <div style="margin-top: 71px;"><img alt="" src="{{ url('/img/ilustracionmail.jpeg') }}"></div>
        <br>
      </div>
    </div>
  </body>
</html>

