<?php
	require __DIR__ .  '/vendor/autoload.php';
	error_reporting(E_ALL);
	ini_set('display_errors', '1');

	// MI CORREO..
	MercadoPago\SDK::setAccessToken('TEST-605697363416524-120218-9ca9fb6681037e6fd71572f282ea10fd-495978679'); 	// Agrega credenciales
	
	// Referencias..
	// https://www.mercadopago.com.ar/developers/es/guides/payments/web-payment-checkout/v1/receive-payments/	
	
	$payer = new MercadoPago\Payer();
	 
	$payer->name = "Charles";
	$payer->surname = "Bonilla";
	//$payer->email = "spilat@correoargentino.com.ar";
	$payer->date_created = "2018-06-02T12:58:41.425-04:00";
	$payer->phone = array( "area_code" => "", "number" => "943.061.692");
	$payer->identification = array( "type" => "DNI", "number" => "12345678");
	$payer->address = array("street_name" => "Avenida Laura Rascón","street_number" => 1621,"zip_code" => "57512");

	$preference 		= new MercadoPago\Preference(); 	// Crea un objeto de preferencia
	$item1 				= new MercadoPago\Item(); 			// Crea un ítem en la preferencia
	$item1				= array( "title" => "Mi producto 1", "quantity" => 1, "unit_price" => 1.56 );
	$item2 				= new MercadoPago\Item(); 			// Crea un ítem en la preferencia
	$item2				= array( "title" => "Mi producto 2", "quantity" => 10, "unit_price" => 1.00 );
	
	$preference->items 	= array($item1, $item2);
	$preference->payer = $payer;

	// --------------------------------------
	// binary_mode = true 
	// --------------------------------------
	// Es para pagos que solo pueden resultar aprobado o rechazado, es decir, 
	// nunca van haber pagos pendiente o en proceso, solo aprobado o rechazado.
	$preference->binary_mode = true;
		
	$preference->back_urls = array(
		"success" => "http://b1842zacw0129/mercadopago/?x=success",
		"failure" => "http://b1842zacw0129/mercadopago/?x=failure",
		"pending" => "http://b1842zacw0129/mercadopago/?x=pending"
	);
	//$preference->auto_return = "approved";
	
	// https://www.mercadopago.com.ar/developers/es/guides/localization/payment-methods/
	
	//"excluded_payment_methods" => array(array("id" => "account_money")),
	$preference->payment_methods = array(
		"excluded_payment_methods" => array (),
		"excluded_payment_types" => array (
			array ( "id" => "ticket" ),
			array ( "id" => "atm" )
		),
		"installments" => 1
	);

	$preference->save();		

	$mensaje = "x";
	if ( isset( $_GET[ "x" ] ) ) {
		$mensaje = $_GET[ "x" ];
	}

	// ////////////////////////////////////////////////////////////////////////////////////////////
	// VENDEDOR/COMPRADOR
	//
	// Para crear un usuario de prueba en mercado pago. Te deja crear hasta 10.
	// Al ejecutar la url con el parametro ?cuser, este codigo va a generar un usuario de mercadopago 
	// Lo datos que muestre guardarlos para posterior uso del usuario y password.
	// Lo ideal es crear dos, uno que actue de vendedor y otro de comprador, para poder probar el pago
	// con autenticación en mercadopago, usar el acces_token del vendedor en la aplicación y cuando se desea
	// pagar autenticar con los datos del segundo usuario que creastes (comprador).
	//
	// Para ver credenciales..
	// https://www.mercadopago.com/mla/account/credentials (tenes que estar logueado con el usuario vendedor)
	//
	// Datos usuarios..
	//
	// Vendedor: {"id":497760155,"nickname":"TETE128588","password":"qatest5309","site_status":"active","email":"test_user_26487275@testuser.com"} 
	// Comprador: {"id":497761141,"nickname":"TESTCGXENUQW","password":"qatest6102","site_status":"active","email":"test_user_30218513@testuser.com"} 
	//
	// Si por algún motivo no funcionan los usuarios creados (vendedor, comprador) generar nuevos, ya
	// que es posible que expiren despues de un determinado tiempo.
	//
	// ////////////////////////////////////////////////////////////////////////////////////////////
	if ( isset($_GET[ "cuser" ] ) ) {
		
		function enviar($parametrospost,$urlpost)
		{
			$curl = curl_init();
			curl_setopt($curl, CURLOPT_URL, $urlpost);
			curl_setopt($curl, CURLOPT_POST, true);
			curl_setopt($curl, CURLOPT_POSTFIELDS, $parametrospost);
			curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($curl, CURLOPT_HEADER, false);
			curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
			curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
			$respuesta = trim(curl_exec($curl));
			curl_close($curl);
			return $respuesta ;
		}
		
		// Token cuenta de Correo.. (Este token me lo paso kol)
		$token = "TEST-605697363416524-120218-9ca9fb6681037e6fd71572f282ea10fd-495978679";
		$url = "https://api.mercadopago.com/users/test_user?access_token=$token";
		$vars = "{\"site_id\":\"MLA\"}";

		echo( "<h1 style='padding:10px;color:white;background:green;'>Copiar los datos y guardarlos..<br/><br/>" . enviar($vars, $url) . "</h1>");

	}
	
	// NOTIFICACIONES
	//
	// https://www.mercadopago.com.ar/developers/es/guides/notifications/ipn/

?>
<html>
	<head>
		<title>Prueba - Smart Checkout - Mercado Pago</title>
	</head>
	<body style="margin:16px;border:1px solid #f1f1f1;padding:8px;border-radius:8px;">
		<h3>Pruebas Smart Checkout</h3>
		<div style="background:#fbfcbf;padding:8px;">
			- Como DNI pueden poner "00000000", en nombre y apellido poner "Nombre y Apellido"<br/>&nbsp;&nbsp;y cuando solicite email uno personal ya que como es prueba no esta enviandolo, aunque<br/>&nbsp;&nbsp;se le puede pasar el que esta usando en MiCorreo para evitar que lo escriba (si se configura).<br/><br/>
			- Si por algún motivo tira un error del tipo "Fatal error: Uncaught Exception: SSL certificate problem: self ..." <br/>&nbsp;&nbsp;recargue la página nuevamente (pulsar F5), ya que este ejemplo se esta ejecutando en mi maquina y no<br/>&nbsp;&nbsp;dispone de HTTPS (Certificado de seguridad).
		</div>
		<br/>
		<b>Tarjetas de prueba (copiar un numero de tarjeta)</b>
		<br/><br/>
		<table class="table-0" style="width:600px;" border="1"> 
			<tbody>
				<tr>
					<th>Tarjeta</th>
					<th>Número</th>
					<th>CVV</th>
					<th>Fecha de vencimiento</th>
				</tr>
				<tr>
					<td>Mastercard</td>
					<td>5031 7557 3453 0604</td>
					<td>123</td>
					<td>11/25</td>
				</tr>
				<tr>
					<td>Visa</td>
					<td>4170 0688 1010 8020</td>
					<td>123</td>
					<td>11/25</td>
				</tr>
				<tr>
					<td>American Express</td>
					<td>3711 8030 3257 522</td>
					<td>1234</td>
					<td>11/25</td>
				</tr>
			</tbody>
		</table>
		<br/>
		<hr style="border:1px solid #f1f1f1;"/>
		<br/>
		<!-- action antes ->  /procesar-pago -->
		<b>Modal..</b><br/><br/><form action="?x=success" method="POST"><script src="https://www.mercadopago.com.ar/integrations/v1/web-payment-checkout.js" data-preference-id="<?php echo $preference->id; ?>"></script></form>			
		<div  style="background:#f1f1f1;padding:8px;border-radius:8px;border:1px solid silver;">
			<b>Respuesta Modal (Al realizar un pago)...</b><br/><br/>
			
<?php $count = count($_POST); if ( $count == 0 ) { ?>
<pre>
array(9) {
  ["preference_id"]
  ["external_reference"]
  ["back_url"]
  ["payment_id"] (Numero de operación de MP)
  ["payment_status"]
  ["payment_status_detail"]
  ["merchant_order_id"]
  ["processing_mode"]
  ["merchant_account_id"]
}

<b>Respuesta Ejemplo..</b>

array(10) {
  ["_token"]=>
  string(40) "OeGAoaXA9pSbG9DLRkwrcHUjcqCgp56oF52owLWm"
  ["preference_id"]=>
  string(46) "495978679-bff86865-1283-4235-9d3f-848c93ff2860"
  ["external_reference"]=>
  string(0) ""
  ["back_url"]=>
  string(324) "http://wcpd.correo.local/MiCorreo/public/mercadopago/form?mpmsg=success&collection_id=24987412&collection_status=approved&external_reference=null&payment_type=credit_card&merchant_order_id=1292358193&preference_id=495978679-bff86865-1283-4235-9d3f-848c93ff2860&site_id=MLA&processing_mode=aggregator&merchant_account_id=null"
  ["payment_id"]=>
  string(8) "24987412"
  ["payment_status"]=>
  string(8) "approved"
  ["payment_status_detail"]=>
  string(10) "accredited"
  ["merchant_order_id"]=>
  string(10) "1292358193"
  ["processing_mode"]=>
  string(10) "aggregator"
  ["merchant_account_id"]=>
  string(0) ""
}

<?php } else { ?><pre style="background: #26b36a;padding:8px;color:white;"><?php var_dump($_POST); } ?>
</pre>
		</div>
		<br/>
		<hr style="border:1px solid #f1f1f1;"/>
		<br/>
		<b>Redirección (redirect)..</b><br/><br/><a href="<?php echo $preference->init_point; ?>">Pagar con Mercado Pago</a>
		<br/><br/>
		<pre style="background:#f1f1f1;padding:8px;border-radius:8px;border:1px solid silver;">
<b>Esto usando redirect, es decir sin usar modal.</b>

Al pulsar..

- Tarjeta
	- Pantalla "Ingresa los datos de la tarjeta"
		- Si pulsa "Cancelar", vuelve a la pantalla "¿Como queres pagar?"
		- Si pulsa "Continuar"
			- Pantalla "Revisa si esta todo bien"
				- Pide email para ingresar
				- Si pulsa "Volver a MiCorreo", retorna a la dirección $preference->back_urls["failure"]
				- Si pulsa "Pagar" (cargado el mail manual o si ya se lo pasamos via MiCorreo)
					- Va a la pantalla que dice "¡Listo! Se acredito tu pago" y retorna a la direccion $preference->back_urls["success"] en 5 _ 
					  segundos (si auto_return = "approved" ) o si se pulsa el boton "Volver al Sitio" va a la misma dirección de success.

Para todos estos casos aplica (*)..

-  Efectivo
	- Pago Facil
	- Rapipago
	- Provincia NET Pagos
	- Cobro Express
	- Kioscos y otros lugares cercanos
	
- Transferencia por Red Link
	- Cajero automático	
	- Home banking
	
(*) Si pulsa "Volver a MiCorreo", retorna a la dirección $preference->back_urls["failure"]

		</pre>
	</body>
</html>
