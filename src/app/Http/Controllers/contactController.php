<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Audits;
use Route;
use Illuminate\Support\Facades\Validator;
use App\Mail\ErrorMail;
use App\Mail\EmailSendContact;
use App\Mail\EmailSendReclamos;
use App\Mail\EmailSendBajaCuenta;
use App\Mail\IntegracionesEmail;
use App\Http\Controllers\SucursalesController;
use App\Parametros;
use App\comunes;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\CustomLogger;
use App\DatosAdicionales;
use App\Mail\EmailSendReclamoFF;
use Illuminate\Support\Facades\File;

use Illuminate\Support\Facades\Mail;


/*
 * @fechamod                     2018-06-14
 * @modifications
 * GCar - 1.0.2 - 2018-05-20 - Se sacan los campos requeridos en reclamos (como datos del destinatario, datos del servicio como TN).
 * GCar - 1.0.3 - 2018-05-31 - Se cambia asunto por comentarios en contactosend
 * GCar - 1.0.4 - 2018-06-08 - Se agrega un input hidden cuando el reclamo fue exitoso.
 * GCar - 1.0.5 - 2018-06-14 - Se agrega el parametro $descripcion en getVistaReclamo
 * GCar - 1.0.6 - 2018-11-08 - Se agrega cod area y telefono en contactosend.
 * SPantaleo - 1.0.7 - 2019-02-19 - Se agrego re-captcha
 * 
 */
class contactController extends Controller
{
	public function __construct()
	{
	}
	public function email_rules(array $data)
	{
		$messages = [
			'email.required' => 'Por favor, ingresá tu email'
		];

		$validator = Validator::make($data, [
			// 'g-recaptcha-response' => 'required|recaptcha', //activar en ambiente test/prod
			'email' => 'required|string|email|max:255'
		], $messages);
		return $validator;
	}
	public function contactosend(Request $request)
	{
		$usu_id = Auth::id();
		$objCom = new comunesController();
		$mensaje = "";
		$perror = 0;


		if (isset($usu_id)) { //esta logueado

			$usuario = $objCom->devolverPadreWS();

			$nombre = $usuario->extradata->razonSocial;
			$calle = $usuario->extradata->calle;
			$localidad = $usuario->extradata->LOCALIDAD;
			$cp = $usuario->extradata->CP;
			$provincia = $usuario->extradata->provincia;
			$tipo_documento = $usuario->extradata->indicadorCategoriaFiscal;
			$documento = $usuario->extradata->nroIdentificacionFiscal;
			$email = $usuario->extradata->email;

			$request->merge([
				'nombre' => $nombre,
				'calle' => $calle,
				'localidad' => $localidad,
				'cp' => $cp,
				'provincia' => $provincia,
				'tipo_documento' => $tipo_documento,
				'documento' => $documento,
				'email' => $email,
			]);
		}

		if ((!isset($request->nombre)) || (trim($request->nombre) == "")) {
			$mensaje .= "Nombre<br/>";
		}

		$validator = $this->email_rules($request->all());

		$mensajes = $validator->errors()->all();


		for ($i = 0; $i < COUNT($mensajes); $i++) {
			$mensaje .= $mensajes[$i] . " ";
		}

		$telefono = "";
		$codigo_area = "";
		$telefononro = "";

		if (!isset($usu_id)) {
			if (isset($request->codigo_area))
				$codigo_area = $request->codigo_area;

			if (isset($request->telefono))
				$telefononro = $request->telefono;
		}

		$telefono = $codigo_area . " " . $telefononro;

		if ((isset($usu_id)) && ((!isset($request->calle)) || (trim($request->calle) == "")))
			$mensaje .= "Direcci&oacute;n<br/>";

		if ((isset($usu_id)) && ((!isset($request->localidad)) || (trim($request->localidad) == "")) && ($request->asuntoreadonly != 'S'))
			$mensaje .= "Localidad<br/>";

		if ((isset($usu_id)) && ((!isset($request->cp)) || (trim($request->cp) == "")))
			$mensaje .= "C&oacute;digo postal<br/>";

		if ((isset($usu_id)) && ((!isset($request->provincia)) || (trim($request->provincia) == "")))
			$mensaje .= "Provincia<br/>";

		if ((isset($usu_id)) && ((!isset($request->tipo_documento)) || (trim($request->tipo_documento) == "")))
			$mensaje .= "Tipo de documento<br/>";

		if ((isset($usu_id)) && ((!isset($request->documento)) || (trim($request->documento) == "")))
			$mensaje .= "Nro de documento<br/>";

		if ((!isset($request->asunto)) || (trim($request->asunto) == ""))
			$mensaje .= "Asunto<br/>";

		if ((!isset($request->mensaje)) || (trim($request->mensaje) == ""))
			$mensaje .= "Descripci&oacute;n del problema<br/>";

		if ($mensaje != "") {
			$mensaje = "Ingrese los siguientes campos<br/>" . $mensaje;
			$perror = 1;
		} else {
			$email = ParametroController::getParametro('MAIL_CONTACTO');
			if ((!isset($email)) || ($email == "")) {
				$perror = 1;
				$mensaje = "Error al intentar procesar tu solicitud, por favor intentalo en unos instantes.";
				$subj = "WCP - Enviar mensaje de contacto";
				$msg_header = "Estado: ERR metodo contactController\\contactosend \n";
				$msg = " Problemas al enviar mail, mail de contacto no seteado en base de datos. ";
				$email = ParametroController::getParametro('MAIL_ERROR');
				$email_CC = ParametroController::getParametro('MAIL_ERROR_CC');
				$usuario = new \stdClass();
				$usuario->mail = $request->email;
				$usuario->email = $request->email;
				//envia mails 
				$mensajecontacto = $objCom->treatStr($request->mensaje);
				$nombre = $objCom->treatStr($request->nombre);
				$email2 = $objCom->treatStr($request->email);


				CustomLogger::logError(14, $msg);
				//\Mail::to( $email )->cc($email_CC)->send(new ErrorMail($usuario, $msg_header . $msg, $subj));

				//$objCom->auditar($request,0, "login","contactController\\contactosend",'{"error":"No se seteo el mail de contacto en la base o eata vacio","emaildelcontacto":"' . $email2 . '","mensaje": "' . $mensajecontacto . '" ,"nombre":"' . $nombre . '"}');
			} else {

				\Mail::to($email)->send(new EmailSendContact(
					$objCom->treatStr($request->nombre),
					$objCom->treatStr($request->email),
					$objCom->treatStr($telefono),
					$objCom->treatStr($request->tipo_documento),
					$objCom->treatStr($request->documento),
					$objCom->treatStr($request->asunto),
					$objCom->treatStr($request->mensaje),
					$objCom->treatStr($request->calle),
					$objCom->treatStr($request->localidad),
					$objCom->treatStr($request->cp),
					$objCom->treatStr($request->provincia)
				));

				//$mensaje = "Recibimos tu solicitud!<br>" . $objCom->treatStr($request->nombre) . ", nuestros operadores recibieron tu solicitud y analizaremos tus comentarios.<br>Gracias!";

				$mensaje = "Tu reclamo ha sido iniciado con &eacute;xito.<br>" . $objCom->treatStr($request->nombre) . ", nuestros operadores recibieron tu solicitud y estaremos comunic&aacute;ndote la resoluci&oacute;n por correo electr&oacute;nico lo antes posible.<br>Gracias!<input type='hidden' value='TODOOK' />";

				// SIEMPRE redirigir con flash (evita JSON)
				$perror = 0;
				// return back()->with('toast_success', $mensaje);

			}
		}
		$extradata = array("size" => "LARGE");
		$esreadonly = "";
		if (Auth::user()) {
			$esreadonly = " disabled ";
		}
		$redir = "";
		if ((isset($request->redir)) && ($request->redir != "")) {
			$redir = $request->redir;
		}
		$asuntoreadonly = "";
		if ((isset($request->asuntoreadonly)) && ($request->asuntoreadonly != "")) {
			$asuntoreadonly = $request->asuntoreadonly;
		}

		return view('contacto', [
			'msg' => $mensaje,
			'modals' => $objCom->getModals("", $extradata),
			'nombre' => $objCom->cleanLine($request->nombre),
			'email' => $objCom->cleanLine($request->email),
			'telefono' => $objCom->cleanLine($telefononro),
			'cod_area' => $objCom->cleanLine($codigo_area),
			'calle' => $objCom->cleanLine($request->calle),
			'localidad' => $objCom->cleanLine($request->localidad),
			'cp' => $objCom->cleanLine($request->cp),
			'provincia' => $objCom->cleanLine($request->provincia),
			'tipo_documento' => $objCom->cleanLine($request->tipo_documento),
			'tipo_documento_codigo' => $objCom->cleanLine($request->tipo_documento_codigo),
			'documento' => $objCom->cleanLine($request->documento),
			'asunto' => $objCom->cleanLine($request->asunto),
			'mensaje' => $objCom->cleanLine($request->mensaje),
			'perror' => $perror,
			'esreadonly' => $esreadonly,
			'redir' => $redir,
			'asuntoreadonly' => $asuntoreadonly
		]);
	}
	public function getVistaReclamo($envio_id, $mensaje = "", $perror = "0", $asunto = "", $descripcion = "", $detalle = "")
	{

		$objCom = new comunesController();
		$param = array("size" => "LARGE");
		$usuario = $objCom->devolverPadreWS();
		$destino_nombre = "";
		$destino_calle = "";
		$tntyt = "";
		$importe = "";
		$valorcontenido = "";
		$LOCALIDAD = "";
		$PROVINCIA = "";
		$CP = "";
		$esreadonly = "";
		$usatn = "N";
		$usu_id = Auth::id();
		if ((isset($envio_id)) && ($envio_id != "")) {

			$datosEnv = DB::table('envios')->where([['id', '=', $envio_id]])->get();
			if (COUNT($datosEnv) > 0) {
				//CONTROLO QUE EL ENVIO SEA MIO O DE MI HIJO.
				$esNuestroEnvio = false;

				//SI EL ID DE USUARIO DEL ENVIO ES MI HIJO LO COMPRUEBO
				if ($objCom->esMiHijo($datosEnv[0]->id_user)) {
					$esNuestroEnvio = true; //EL ENVIO ES DE MI HIJO.
				} else if ($datosEnv[0]->id_user == $usu_id) {
					$esNuestroEnvio = true; //SI NO ERA DE MI HIJO CONTROLO QUE SEA MIO.
				}

				if ($esNuestroEnvio == true) {
					$esreadonly = " disabled ";
					$datoProv = DB::table('TMP_PROVINCIA')
						->where([['PRO_CODIGO', '=', $datosEnv[0]->destino_provincia]])->get();

					if (COUNT($datoProv) > 0) {
						$PROVINCIA = $datoProv[0]->PRO_NOMBRE;
					}

					//dd('ber',$datosEnv[0]);
					$localidad_origen = $datosEnv[0]->origen_localidad;
					$destino_nombre = $datosEnv[0]->destino_nombre;
					$destino_calle = $datosEnv[0]->destino_calle . " " . $datosEnv[0]->destino_altura;
					$LOCALIDAD = $datosEnv[0]->destino_localidad;
					$CP = $datosEnv[0]->destino_cp;
					$tntyt = $datosEnv[0]->tn;
					$importe = $datosEnv[0]->precioUnitario;
					$valorcontenido = $datosEnv[0]->valor;
					$usatn = "S"; //ES QUE TIENE LOS DATOS DEL TN PARA MOSTRAR
					$tipo_producto = $datosEnv[0]->tipo_producto;
				}

			}

		}
		if ($tipo_producto == 'CP') {
			$tpproducto = "Paq.ar Clásico";
		} else if ($tipo_producto == 'EP') {
			$tpproducto = "Paq.ar Expreso";
		} else if ($tipo_producto == 'UP') {
			$tpproducto = "Paq.ar HOY";
		}

		$producto_UTF = iconv("UTF-8", "ISO-8859-1", $objCom->treatStr($tpproducto));
		$asuntoTotal = $asunto . " - " . $producto_UTF;
		return view('reclamos', [
			'modals' => $objCom->getModals("0", $param),
			'msg' => $mensaje,
			'esreadonly' => $esreadonly,
			'usuario' => $usuario,
			'localidad_origen' => $localidad_origen,
			'destino_nombre' => $destino_nombre,
			'destino_calle' => $destino_calle,
			'LOCALIDAD' => $LOCALIDAD,
			'PROVINCIA' => $PROVINCIA,
			'CP' => $CP,
			'tntyt' => $tntyt,
			'importe' => $importe,
			'valorcontenido' => $valorcontenido,
			'usatn' => $usatn,
			'envio_id' => $envio_id,
			'huboerror' => $perror,
			'asunto' => $asuntoTotal,
			'descripcion' => $descripcion,
			'detalle' => $detalle,
			'tipo_producto' => $tipo_producto,
		]);

	}
	public function reclamossend(Request $request)
	{

		$objCom = new comunesController();
		$mensaje = "";
		$perror = "1";
		//DATOS DEL REMITENTE//////////////////////////////////////////////////////////////
		if ((!isset($request->nombre)) || (trim($request->nombre) == ""))
			$mensaje .= "Raz&oacute;n social / Nombre completo<br/>";

		if ((!isset($request->documento)) || (trim($request->documento) == ""))
			$mensaje .= "DNI / CUIT / CUIL<br/>"; // kn-172 - b - add DNI /

		if ((!isset($request->calle)) || (trim($request->calle) == ""))
			$mensaje .= "Domicilio<br/>";

		if ((!isset($request->localidad)) || (trim($request->localidad) == ""))
			$mensaje .= "Localidad<br/>";

		if ((!isset($request->cp)) || (trim($request->cp) == ""))
			$mensaje .= "C&oacute;digo postal<br/>";

		if ((!isset($request->provincia)) || (trim($request->provincia) == ""))
			$mensaje .= "Provincia<br/>";

		$request_data = $request->All();
		$validator = $this->email_rules_sincaptcha($request_data); // kb-59
		if ($validator->fails()) {
			$mensaje .= "Debe ingresar un correo electr&oacute;nico v&aacute;lido<br/>";
		}

		if ((!isset($request->telefono)) || (trim($request->telefono) == ""))
			$mensaje .= "Tel&eacute;fono<br/>";

		//DATOS DEL DESTINATARIO//////////////////////////////////////////////////////////////
		if ((!isset($request->nombre_des)) || (trim($request->nombre_des) == ""))
			$mensaje .= "Nombre del destinatario<br/>";

		if ($request->esreadonly != "disabled" && (!isset($request->calle_des) || trim($request->calle_des) == ""))
			$mensaje .= "Domicilio del destinatario<br/>";

		if ($request->esreadonly != "disabled" && (!isset($request->destino_localidad) || trim($request->destino_localidad) == ""))
			$mensaje .= "Localidad del destinatario<br/>";

		if ((!isset($request->destino_cp)) || (trim($request->destino_cp) == ""))
			$mensaje .= "C&oacute;digo postal del destinatario<br/>";

		if ((!isset($request->destino_provincia)) || (trim($request->destino_provincia) == ""))
			$mensaje .= "Provincia del destinatario<br/>";


		//DATOS DEL SERVICIO//////////////////////////////////////////////////////////////
		if ((!isset($request->tn)) || (trim($request->tn) == ""))
			$mensaje .= "TN<br/>";

		if ((!isset($request->importe)) || (trim($request->importe) == ""))
			$mensaje .= "Importe abonado por el servicio<br/>";

		if ((!isset($request->valor)) || (trim($request->valor) == ""))
			$mensaje .= "Valor del contenido<br/>";

		if ((!isset($request->detalle)) || (trim($request->detalle) == ""))
			$mensaje .= "Descripci&oacute;n del contenido<br/>";


		if ((!isset($request->asunto)) || (trim($request->asunto) == ""))
			$mensaje .= "Asunto<br/>";

		if ((!isset($request->descripcion)) || (trim($request->descripcion) == ""))
			$mensaje .= "Descripci&oacute;n<br/>";

		if ($mensaje != "") {
			$mensaje = "Ingrese los siguientes campos<br/>" . $mensaje;
		} else {
			$email = ParametroController::getParametro('MAIL_RECLAMO');
			if ((!isset($email)) || ($email == "")) {
				$mensaje = "Error al intentar procesar tu solicitud, por favor intentalo en unos instantes.";
				$subj = "WCP - Enviar mensaje de reclamo de " . $request->email;
				$msg_header = "Estado: ERR metodo contactController\\reclamossend \n";
				$msg = " Problemas al enviar mail, mail de reclamo no seteado en base de datos. ";
				$email = ParametroController::getParametro('MAIL_ERROR');
				$email_CC = ParametroController::getParametro('MAIL_ERROR_CC');
				$usuario = new \stdClass();
				$usuario->mail = $request->email;
				$usuario->email = $request->email;
				//envia mails 
				$mensajecontacto = $objCom->treatStr($request->detalle);
				$nombre = $objCom->treatStr($request->nombre);
				$email2 = $objCom->treatStr($request->email);

				CustomLogger::logError(15, $msg, $user);
				//\Mail::to( $email )->cc($email_CC)->send(new ErrorMail($usuario, $msg_header . $msg, $subj));
				//$objCom->auditar($request,0, "login","contactController\\reclamossend",'{"error":"No se seteo el mail de reclamo en la base o eata vacio","emaildelcontacto":"' . $email2 . '","mensaje": "' . $mensajecontacto . '" ,"nombre":"' . $nombre . '"}');
			} else {
				$parametros = array(
					//REMITENTE
					"nombre" => $objCom->treatStr($request->nombre),
					"documento" => $objCom->treatStr($request->documento),
					"calle" => $objCom->treatStr($request->calle),
					"localidad" => $objCom->treatStr($request->localidad),
					"cp" => $objCom->treatStr($request->cp),
					"provincia" => $objCom->treatStr($request->provincia),
					"email" => $objCom->treatStr($request->email),
					"telefono" => $objCom->treatStr($request->telefono),

					//DESTINATARIO
					"nombre_des" => $objCom->treatStr($request->nombre_des),
					"calle_des" => $objCom->treatStr($request->calle_des),
					"destino_localidad" => $objCom->treatStr($request->destino_localidad),
					"destino_cp" => $objCom->treatStr($request->destino_cp),
					"destino_provincia" => $objCom->treatStr($request->destino_provincia),

					//DATOS DEL SERVICIO
					"tn" => $objCom->treatStr($request->tn),
					"tipo_Producto" => $objCom->treatStr($request->tipoProducto),
					"importe" => $objCom->treatStr($request->importe),
					"valor" => $objCom->treatStr($request->valor),
					"detalle" => $objCom->treatStr($request->detalle),
					"asunto" => $objCom->treatStr($request->asunto),
					"descripcion" => $objCom->treatStr($request->descripcion)
				);

				\Mail::to($email)->send(new EmailSendReclamos($parametros));
				$mensaje = "Tu reclamo ha sido iniciado con &eacute;xito.<br>" . $objCom->treatStr($request->nombre) . ", nuestros operadores recibieron tu solicitud y estaremos comunic&aacute;ndote la resoluci&oacute;n por correo electr&oacute;nico lo antes posible.<br>Gracias!<input type='hidden' value='TODOOK' />";
				$perror = "0";
			}
		}

		$asunto = iconv("UTF-8", "ISO-8859-1", $objCom->treatStr($request->asunto));


		return $this->getVistaReclamo($request->envio_id, $mensaje, $perror, $asunto, $objCom->treatStr($request->descripcion), $objCom->treatStr($request->detalle));

	}
	// add fn - kb-59
	public function email_rules_sincaptcha(array $data)
	{
		$messages = [
			'email.required' => 'Por favor, ingresá tu email'
		];

		$validator = Validator::make($data, [
			'email' => 'required|string|email|max:255'
		], $messages);
		return $validator;
	}


	public function contactoIntegraciones(Request $request)
	{
		$objCom = new comunesController();

		$asunto = "Formulario de contacto Integraciones MiCorreo";
		$email = ParametroController::getParametro('MAIL_INTEGRACIONES');
		$email_CC = ParametroController::getParametro('MAIL_INTEGRACIONES_CC');

		if ((!isset($email)) || ($email == "")) {
			$mensaje = "Error al intentar procesar tu solicitud, por favor intentalo en unos instantes.";
			$subj = "WCP - Enviar mensaje de contacto";
			$msg_header = "Estado: ERR metodo contactController\\contactoIntegraciones \n";
			$msg = " Problemas al enviar mail, mail de contacto no seteado en base de datos. ";
			$email = ParametroController::getParametro('MAIL_INTEGRACIONES');
			$email_CC = ParametroController::getParametro('MAIL_INTEGRACIONES_CC');

			$nombre = $request->nombre;
			//envia mails 
			$nombre = $objCom->treatStr($request->nombre);
			$email2 = $objCom->treatStr($request->email);

			CustomLogger::logError(16, $msg, $user);
			//\Mail::to( $email )->cc($email_CC)->send(new ErrorMail($nombre, $msg_header . $msg, $subj));
			//$objCom->auditar($request,0, "Integraciones","contactController\\integracionesSend",'{"error":"No se seteo el mail de contacto en la base o eata vacio","emaildelcontacto":"' . $email2 . '","mensaje": "' . $mensaje . '" ,"nombre":"' . $nombre . '"}');

			return redirect('contact')->with('warning', $mensaje);
		} else {

			\Mail::to($email)->cc($email_CC)->send(new IntegracionesEmail($objCom->treatStr($asunto), $objCom->treatStr($request->razon_social), $objCom->treatStr($request->nombre), $objCom->treatStr($request->cuit), $objCom->treatStr($request->email), $objCom->treatStr($request->cod_area), $objCom->treatStr($request->telefono), $objCom->treatStr($request->sitio_web)));
			$mensaje = "El formulario se envío con éxito!";
		}

		return redirect('contact')->with('status', $mensaje);
	}
	public function solicitarBajaCuenta(Request $request)
	{
		$objCom = new comunesController();
		$mensaje = "";
		$perror = "1";

		if (Auth::user()) {
			/* DATOS DEL USUARIO */
			$usuario = $objCom->devolverPadreWS();

			/* VERIFICAMOS QUE SEA PADRE */
			if (empty($usuario->extradata->esPadre) || $usuario->extradata->esPadre !== true) {
				return response()->json([
					'success' => false,
					'message' => 'Solo el usuario principal (Padre) puede solicitar la baja de la cuenta.'
				]);
			}

			$nombre = $usuario->extradata->razonSocial;
			$emailUsuario = $usuario->extradata->email;
			// $calle = $usuario->extradata->calle;
			$calle = trim(preg_replace('/\s+0$/', '', $usuario->extradata->calle));
			$localidad = $usuario->extradata->LOCALIDAD;
			$cp = $usuario->extradata->CP;
			$provincia = $usuario->extradata->provincia;
			$tipo_documento = $usuario->extradata->indicadorCategoriaFiscal;
			$tipo_documento_codigo = $usuario->extradata->tipoDocumento;
			$documento = $usuario->extradata->nroIdentificacionFiscal;
			$nroCliente = $usuario->extradata->nroCliente;

			/* OBTENEMOS MAIL DE DESTINO DESDE PARÁMETROS */
			$mailDestino = ParametroController::getParametro('MAIL_RECLAMO');
			if ((!isset($mailDestino)) || ($mailDestino == "")) {
				$mensaje = "Error al intentar procesar tu solicitud, por favor intentalo en unos instantes.";
				$msg = "Problemas al enviar mail, mail de baja no seteado en base de datos.";
				CustomLogger::logError(15, $msg);

				return response()->json([
					'success' => false,
					'message' => $mensaje
				]);
			}

			/* ARMAMOS PARÁMETROS PARA EL MAIL */
			$parametros = [
				"nombre" => $nombre,
				"documento" => $documento,
				"tipo_documento" => $tipo_documento,
				"calle" => $calle,
				"localidad" => $localidad,
				"cp" => $cp,
				"provincia" => $provincia,
				"email" => $emailUsuario,
				"nroCliente" => $nroCliente
			];

			\Mail::to($mailDestino)->send(new EmailSendBajaCuenta($parametros));

			$mensaje = "¡Recibimos tu solicitud!<br>" .
				"En breve te comunicaremos por email tu número de gestión. Una vez confirmada la baja de tu usuario, ya no será posible que recuperes el historial de tu cuenta.";

			return response()->json([
				'success' => true,
				'message' => $mensaje
			]);
		}

		return response()->json([
			'success' => false,
			'message' => 'Debe estar logueado para solicitar la baja.'
		]);
	}

	public function reclamosendff(request $request)
	{
		$asunto = $request->id_asunto;
		$usu_id = Auth::id();
		$objCom = new comunesController();
		$mensaje = "";
		$perror = 0;
		// dd($request->all());

		if (isset($usu_id)) { //esta logueado

			$usuario = $objCom->devolverPadreWS();
			$datos_adicionales = DatosAdicionales::datosAdicionales($usu_id);
			if (!$datos_adicionales || $datos_adicionales->FullFilment !== 1) {
				return redirect()->to(url('/reclamosform'));
			}

			$nombre = $usuario->extradata->razonSocial;
			$calle = $usuario->extradata->calle;
			$localidad = $usuario->extradata->LOCALIDAD;
			$cp = $usuario->extradata->CP;
			$provincia = $usuario->extradata->provincia;
			$tipo_documento = $usuario->extradata->indicadorCategoriaFiscal;
			$documento = $usuario->extradata->nroIdentificacionFiscal;
			$email = $usuario->extradata->email;
			$nrocliente = $usuario->extradata->nroCliente;
			$telefono = $usuario->extradata->telefono;
			$fulfillment = $datos_adicionales->FullFilment;


			$request->merge([
				'nombre' => $nombre,
				'calle' => $calle,
				'localidad' => $localidad,
				'cp' => $cp,
				'provincia' => $provincia,
				'tipo_documento' => $tipo_documento,
				'documento' => $documento,
				'email' => $email,
				'telefono' => $telefono
			]);
		}
		// dd($request->all());
		if ((!isset($request->nombre)) || (trim($request->nombre) == "")) {
			$mensaje .= "Nombre<br/>";
		}

		$validator = $this->email_rules($request->all());

		$mensajes = $validator->errors()->all();


		for ($i = 0; $i < COUNT($mensajes); $i++) {
			$mensaje .= $mensajes[$i] . " ";
		}

		$codigo_area = "";
		$telefononro = "";

		if (!isset($usu_id)) {
			if (isset($request->codigo_area))
				$codigo_area = $request->codigo_area;

			if (isset($request->telefono))
				$telefononro = $request->telefono;
		}

		$telefonoanom = $codigo_area . " " . $telefononro;

		if ((isset($usu_id)) && ((!isset($request->calle)) || (trim($request->calle) == "")))
			$mensaje .= "Direcci&oacute;n<br/>";

		if ((isset($usu_id)) && ((!isset($request->localidad)) || (trim($request->localidad) == "")) && ($request->asuntoreadonly != 'S'))
			$mensaje .= "Localidad<br/>";

		if ((isset($usu_id)) && ((!isset($request->cp)) || (trim($request->cp) == "")))
			$mensaje .= "C&oacute;digo postal<br/>";

		if ((isset($usu_id)) && ((!isset($request->provincia)) || (trim($request->provincia) == "")))
			$mensaje .= "Provincia<br/>";

		if ((isset($usu_id)) && ((!isset($request->telefono)) || (trim($request->telefono) == "")))
			$mensaje .= "Tel&eacute;fono<br/>";

		if ((isset($usu_id)) && ((!isset($request->tipo_documento)) || (trim($request->tipo_documento) == "")))
			$mensaje .= "Tipo de documento<br/>";

		if ((isset($usu_id)) && ((!isset($request->documento)) || (trim($request->documento) == "")))
			$mensaje .= "Nro de documento<br/>";

		if ((!isset($request->asunto)) || (trim($request->asunto) == ""))
			$mensaje .= "Asunto<br/>";

		switch ($asunto) {
			case 'NOVSTOCK':
				if ((!isset($request->sku)) || (trim($request->sku) == "")) {
					$mensaje .= "SKU<br/>";
				}

				if ((!isset($nrocliente)) || (trim($nrocliente) == "")) {
					$mensaje .= "N&deg; de Cliente<br/>";
				}

				if ((!isset($request->fecha_hora_consulta)) || (trim($request->fecha_hora_consulta) == "")) {
					$mensaje .= "Fecha y Hora de la Consulta<br/>";
				} else {
					$fechaConsulta = strtotime($request->fecha_hora_consulta);
					$ahora = time();

					if ($fechaConsulta === false) {
						$mensaje .= "La fecha y hora ingresadas no son válidas<br/>";
					} elseif ($fechaConsulta > $ahora) {
						$mensaje .= "La fecha y hora no pueden ser futuras<br/>";
					}
				}

				// Validar existencia de SKU
				$result = DB::select('EXEC SP_WEB_SKU_AMC @accion = ?, @sku = ?', ['EXISTE_SKU', $request->sku]);
				$existeSku = $result[0]->existe ?? 0;
				if ($existeSku != 1) {
					$mensaje .= "El SKU ingresado no existe en el sistema<br/>";
				}

				$result = DB::select('EXEC SP_WEB_SKU_AMC @accion = ?, @sku = ?, @cliente = ?', ['EXISTE_SKU', $request->sku, $nrocliente]);
				$existeSku = $result[0]->existe ?? 0;
				if ($existeSku != 1) {
					$mensaje .= "El SKU ingresado no existe para este cliente<br/>";
				}

				if ($fulfillment == 0 || is_null($fulfillment)) {
					$mensaje .= "El cliente no cuenta con el servicio de Fullfilment activado<br/>";
				}

				if (strlen(strip_tags($request->msgerror)) >= 500) {
					$mensaje .= "El mensaje de error observado no puede superar los 500 caracteres<br/>";
				}

				$canalesPermitidos = ["WEB", "APP"];
				if ($request->canal_modulo !== null && $request->canal_modulo !== "") {
					if (!in_array($request->canal_modulo, $canalesPermitidos)) {
						$mensaje .= "El canal del módulo no es válido. Debe ser uno de: " . implode(", ", $canalesPermitidos) . "<br/>";
					}
				}
				break;

			// case 'DIFFARMENVI':
			// 	$tn = $request->tn;
			// 	$sku = $request->sku;
			// 	$cantidad_armada = $request->cantidad_armada;
			// 	$cantidad_solicitada = $request->cantidad_declarada; // alias “solicitada”
			// 	$lote = $request->lote ?? null;

			// 	// --- Validaciones básicas (acumulan en $mensaje como el resto del controller)
			// 	if ((!isset($tn)) || (trim($tn) == "")) {
			// 		$mensaje .= "N&deg; TN (tracking) o ID cliente<br/>";
			// 	}
			// 	if ((!isset($sku)) || (trim($sku) == "")) {
			// 		$mensaje .= "SKU<br/>";
			// 	}
			// 	if ((!isset($cantidad_armada)) || (trim($cantidad_armada) == "")) {
			// 		$mensaje .= "Cantidad armada<br/>";
			// 	}
			// 	if ((!isset($cantidad_solicitada)) || (trim($cantidad_solicitada) == "")) {
			// 		$mensaje .= "Cantidad solicitada<br/>";
			// 	}

			// 	// Numéricos y no negativos
			// 	if ($cantidad_armada !== null && $cantidad_armada !== "" && (!is_numeric($cantidad_armada) || $cantidad_armada < 0)) {
			// 		$mensaje .= "La cantidad armada debe ser un n&uacute;mero no negativo<br/>";
			// 	}
			// 	if ($cantidad_solicitada !== null && $cantidad_solicitada !== "" && (!is_numeric($cantidad_solicitada) || $cantidad_solicitada < 0)) {
			// 		$mensaje .= "La cantidad solicitada debe ser un n&uacute;mero no negativo<br/>";
			// 	}

			// 	// Si ya hay errores, cortamos acá (el controller se encarga más abajo de devolver el JSON de error)
			// 	if ($mensaje != "") {
			// 		break;
			// 	}

			// 	// Normalización
			// 	$cant_arm = floatval($cantidad_armada);
			// 	$cant_sol = floatval($cantidad_solicitada);

			// 	// --- Pertenencia SKU ↔ TN (si el SP existe)
			// 	$pertenece = true; // default: true para no bloquear si no hay SP; Operaciones valida después
			// 	try {
			// 		$res = \DB::select('EXEC SP_WEB_TN_SKU @accion = ?, @tn = ?, @sku = ?', ['PERTENECE', $tn, $sku]);
			// 		if (isset($res[0])) {
			// 			$pertenece = (intval($res[0]->pertenece ?? 0) === 1);
			// 		}
			// 	} catch (\Throwable $th) { /* no bloquea */
			// 	}

			// 	// --- Cálculo de diferencias
			// 	$dif_abs = abs($cant_arm - $cant_sol);
			// 	$dif_pct = null;
			// 	if ($cant_sol > 0) {
			// 		$dif_pct = ($dif_abs / $cant_sol) * 100.0;
			// 	}

			// 	// Si “no hay diferencia” y el SKU pertenece a la TN → RECHAZAR (respetando estilo del controller)
			// 	if ($dif_abs == 0 && $pertenece) {
			// 		$mensaje .= "No se detecta diferencia<br/>";
			// 		break;
			// 	}

			// 	// Severidad: SKU no pertenece
			// 	$severidad = $pertenece ? 'Normal' : 'Alta';

			// 	// --- Umbrales parametrizables (con defaults)
			// 	$TH_ABS = floatval(\App\Http\Controllers\ParametroController::getParametro('TH_ABS') ?? 1);
			// 	$TH_PCT = floatval(\App\Http\Controllers\ParametroController::getParametro('TH_PCT') ?? 10);
			// 	$TH_RECUR_N = intval(\App\Http\Controllers\ParametroController::getParametro('TH_RECUR_N') ?? 3);
			// 	$TH_RECUR_DAYS = intval(\App\Http\Controllers\ParametroController::getParametro('TH_RECUR_DAYS') ?? 30);

			// 	// Prioridad por umbrales
			// 	$prioridad = 'Normal';
			// 	if ($dif_abs >= $TH_ABS || ($dif_pct !== null && $dif_pct >= $TH_PCT)) {
			// 		$prioridad = 'Alta';
			// 	}

			// 	// Recurrencia por SKU (y lote si está)
			// 	$rec_count = 0;
			// 	try {
			// 		$rec = \DB::select('EXEC SP_WEB_RECLAMOS @accion = ?, @sku = ?, @lote = ?, @days = ?', ['RECURRENCIA', $sku, $lote, $TH_RECUR_DAYS]);
			// 		if (isset($rec[0])) {
			// 			$rec_count = intval($rec[0]->cantidad ?? 0);
			// 		}
			// 	} catch (\Throwable $th) { /* no bloquea */
			// 	}
			// 	$alerta_recurrencia = ($rec_count >= $TH_RECUR_N) ? 1 : 0;

			// 	// Auditoría mínima / canal
			// 	$canal_origen = 'MiCorreo-Seller';

			// 	// Pasar estos datos a mails / inserción, uniéndolos al $parametros común
			// 	$parametros_extras = [
			// 		"tn" => $tn,
			// 		"sku" => $sku,
			// 		"cantidad_armada" => $cant_arm,
			// 		"cantidad_solicitada" => $cant_sol,
			// 		"dif_abs" => $dif_abs,
			// 		"dif_pct" => ($dif_pct !== null ? round($dif_pct, 2) : null),
			// 		"severidad" => $severidad,
			// 		"prioridad" => $prioridad,
			// 		"alerta_recurrencia" => $alerta_recurrencia,
			// 		"recurrencia_count" => $rec_count,
			// 		"canal_origen" => $canal_origen,
			// 	];
			// 	if (isset($parametros) && is_array($parametros)) {
			// 		$parametros = array_merge($parametros, $parametros_extras);
			// 	} else {
			// 		$parametros = $parametros_extras;
			// 	}
			// 	break;

			case 'DIFFSTOCK':
				$sku = $request->sku;
				$cantidad_sistema = $request->cantidad_sistema;
				$cantidad_declarada = $request->cantidad_declarada;
				$descripcion_adicional = $request->descripcion_adicional;
				$fecha_comparacion = $request->fecha_comparacion;

				if ((!isset($sku)) || (trim($sku) == "")) {
					$mensaje .= "SKU<br/>";
				}

				if ((!isset($nrocliente)) || (trim($nrocliente) == "")) {
					$mensaje .= "N&deg; de Cliente<br/>";
				}

				$result = DB::select('EXEC SP_WEB_SKU_AMC @accion = ?, @sku = ?', ['EXISTE_SKU', $sku]);
				$existeSku = $result[0]->existe ?? 0;
				if ($existeSku != 1) {
					$mensaje .= "El SKU ingresado no existe en el sistema<br/>";
				}

				$result = DB::select('EXEC SP_WEB_SKU_AMC @accion = ?, @sku = ?, @cliente = ?', ['EXISTE_SKU', $sku, $nrocliente]);
				$existeSku = $result[0]->existe ?? 0;
				if ($existeSku != 1) {
					$mensaje .= "El SKU ingresado no existe para este cliente<br/>";
				}

				if ($fulfillment == 0 || is_null($fulfillment)) {
					$mensaje .= "El cliente no cuenta con el servicio de Fullfilment activado<br/>";
				}

				if ((!isset($cantidad_sistema)) || (trim($cantidad_sistema) == "")) {
					$mensaje .= "Cantidad en sistema<br/>";
				}

				if ($cantidad_sistema < 0) {
					$mensaje .= "La cantidad en sistema no puede ser negativa<br/>";
				}

				if (strlen(trim($cantidad_sistema)) > 5) {
					$mensaje .= "La cantidad en sistema no puede tener más de 5 caracteres<br/>";
				}

				if ((!isset($cantidad_declarada)) || (trim($cantidad_declarada) == "")) {
					$mensaje .= "Cantidad declarada<br/>";
				}

				if ($cantidad_declarada < 0) {
					$mensaje .= "La Cantidad declarada no puede ser negativa<br/>";
				}

				if (strlen(trim($cantidad_declarada)) > 5) {
					$mensaje .= "La Cantidad declarada no puede tener más de 5 caracteres<br/>";
				}

				if ((!isset($fecha_comparacion)) || (trim($fecha_comparacion) == "")) {
					$mensaje .= "Fecha de comparaci&oacute;n<br/>";
				}

				if (strlen(trim($descripcion_adicional)) >= 500) {
					$mensaje .= "La descripción adicional no puede superar los 500 caracteres<br/>";
				}

				if ($cantidad_sistema != "" && $cantidad_declarada != "") {
					if (!is_numeric($cantidad_sistema)) {
						$mensaje .= "La cantidad en sistema debe ser un n&uacute;mero<br/>";
					}
					if (!is_numeric($cantidad_declarada)) {
						$mensaje .= "La cantidad declarada debe ser un n&uacute;mero<br/>";
					}
				}
				break;
			case 'DIFFARMENVI':
				$sku = $request->sku;
				$cantidad_sistema = $request->cantidad_sistema;
				$cantidad_declarada = $request->cantidad_declarada;
				// $descripcion_adicional = $request->descripcion_adicional;
				$fecha_comparacion = $request->fecha_comparacion;

				if ((!isset($sku)) || (trim($sku) == "")) {
					$mensaje .= "SKU<br/>";
				}

				if ((!isset($nrocliente)) || (trim($nrocliente) == "")) {
					$mensaje .= "N&deg; de Cliente<br/>";
				}

				$result = DB::select('EXEC SP_WEB_SKU_AMC @accion = ?, @sku = ?', ['EXISTE_SKU', $sku]);
				$existeSku = $result[0]->existe ?? 0;
				if ($existeSku != 1) {
					$mensaje .= "El SKU ingresado no existe en el sistema<br/>";
				}

				$result = DB::select('EXEC SP_WEB_SKU_AMC @accion = ?, @sku = ?, @cliente = ?', ['EXISTE_SKU', $sku, $nrocliente]);
				$existeSku = $result[0]->existe ?? 0;
				if ($existeSku != 1) {
					$mensaje .= "El SKU ingresado no existe para este cliente<br/>";
				}

				if ($fulfillment == 0 || is_null($fulfillment)) {
					$mensaje .= "El cliente no cuenta con el servicio de Fullfilment activado<br/>";
				}

				if ((!isset($cantidad_sistema)) || (trim($cantidad_sistema) == "")) {
					$mensaje .= "Cantidad armada<br/>";
				}

				if ($cantidad_sistema < 0) {
					$mensaje .= "La Cantidad armada no puede ser negativa<br/>";
				}

				if (strlen(trim($cantidad_sistema)) > 5) {
					$mensaje .= "La Cantidad armada no puede tener más de 5 caracteres<br/>";
				}

				if ((!isset($cantidad_declarada)) || (trim($cantidad_declarada) == "")) {
					$mensaje .= "Cantidad solicitada<br/>";
				}

				if ($cantidad_declarada < 0) {
					$mensaje .= "La Cantidad solicitada no puede ser negativa<br/>";
				}

				if (strlen(trim($cantidad_declarada)) > 5) {
					$mensaje .= "La Cantidad solicitada no puede tener más de 5 caracteres<br/>";
				}

				// if ((!isset($fecha_comparacion)) || (trim($fecha_comparacion) == "")) {
				// 	$mensaje .= "Fecha de comparaci&oacute;n<br/>";
				// }

				// if (strlen(trim($descripcion_adicional)) >= 500) {
				// 	$mensaje .= "La descripción adicional no puede superar los 500 caracteres<br/>";
				// }

				if ($cantidad_sistema != "" && $cantidad_declarada != "") {
					if (!is_numeric($cantidad_sistema)) {
						$mensaje .= "La Cantidad armada debe ser un n&uacute;mero<br/>";
					}
					if (!is_numeric($cantidad_declarada)) {
						$mensaje .= "La Cantidad solicitada debe ser un n&uacute;mero<br/>";
					}
				}
				break;
			default:
				break;
		}
		// dd($mensaje);
		if ($mensaje != "") {
			$mensaje = "Ingrese los siguientes campos<br/>" . $mensaje;
			$perror = 1;
		} else {
			$email_destino = ParametroController::getParametro('MAIL_CONTACTO');
			if ((!isset($email_destino)) || ($email_destino == "")) {
				$mensaje = "Error al intentar procesar tu solicitud, por favor intentalo en unos instantes.";
				$msg = "Problemas al enviar mail, mail de contacto no seteado en base de datos.";
				CustomLogger::logError(15, $msg);

				return response()->json([
					'success' => false,
					'message' => $mensaje
				]);
			} else {
				$dir = storage_path('app/reclamos_adjuntos');
				if (!File::exists($dir)) {
					File::makeDirectory($dir, 0755, true);
				}

				$attachments = [];
				if ($request->hasFile('adjuntos') && is_array($request->file('adjuntos'))) {
					Validator::make($request->all(), [
						'adjuntos.*' => 'mimes:pdf,jpeg,jpg,png,xls,xlsx,csv|max:5120'
					])->validate();

					foreach ($request->file('adjuntos') as $file) {
						if ($file->isValid()) {
							$filename = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file->getClientOriginalName());

							$path = $file->storeAs('reclamos_adjuntos', $filename);

							$attachments[] = [
								'file' => storage_path('app/' . $path),
								'options' => []
							];
						}
					}
				}
				switch ($asunto) {
					case 'NOVSTOCK':
						$parametros = [
							"nombre" => $nombre,
							"documento" => $documento,
							"tipo_documento" => $tipo_documento,
							"calle" => $calle,
							"localidad" => $localidad,
							"cp" => $cp,
							"provincia" => $provincia,
							"email" => $email,
							"telefono" => $telefono,
							"asunto" => $objCom->treatStr($request->asunto),
							"mensaje" => $objCom->treatStr($request->mensaje),
							"sku" => $objCom->treatStr($request->sku),
							"nrocliente" => $nrocliente,
							"fecha_hora_consulta" => $objCom->treatStr($request->fecha_hora_consulta),
							"msgerror" => $objCom->treatStr($request->msgerror),
							"canal_modulo" => $objCom->treatStr($request->canal_modulo)
						];
						break;

					case 'DIFFSTOCK':
						$calculo_diferencia = $this->calculo_diferencia_stock($cantidad_sistema, $cantidad_declarada);
						$parametros = [
							"nombre" => $nombre,
							"documento" => $documento,
							"tipo_documento" => $tipo_documento,
							"calle" => $calle,
							"localidad" => $localidad,
							"cp" => $cp,
							"provincia" => $provincia,
							"email" => $email,
							"telefono" => $telefono,
							"asunto" => $objCom->treatStr($request->asunto),
							"mensaje" => $objCom->treatStr($request->mensaje),
							"sku" => $objCom->treatStr($request->sku),
							"nrocliente" => $nrocliente,
							"cantidad_sistema" => $cantidad_sistema,
							"cantidad_declarada" => $cantidad_declarada,
							"diferencia_absoluta" => $calculo_diferencia['diferencia_absoluta'],
							"diferencia_porcentual" => $calculo_diferencia['diferencia_porcentual'],
							"descripcion_adicional" => $objCom->treatStr($descripcion_adicional),
							"fecha_comparacion" => $objCom->treatStr($fecha_comparacion)
						];
						break;

					case 'INCOCARGPED':
					$descripcion_error = strtoupper($objCom->treatStr($request->descripcion_error)); // normalize text
					$categoria_error = 'Desconocido';

					$rules = [
						'Validación' => ['E_VALIDATION_'],
						'Formato' => ['E_FORMAT_', 'UNEXPECTED TOKEN', 'INVALID CSV'],
						'Comunicación/Timeout' => ['ETIMEDOUT', 'ECONNRESET', '504'],
						'Autenticación/Permisos' => ['401', '403'],
						'Regla de negocio' => ['PESO MÁXIMO', 'SKU INEXISTENTE'],
					];

					foreach ($rules as $categoria => $keywords) {
						foreach ($keywords as $word) {
							if (strpos($descripcion_error, $word) !== false) {
								$categoria_error = $categoria;
								break 2; // stop after first match
							}
						}
					}

					$parametros = [
						"nombre" => $nombre,
						"documento" => $documento,
						"tipo_documento" => $tipo_documento,
						"calle" => $calle,
						"localidad" => $localidad,
						"cp" => $cp,
						"provincia" => $provincia,
						"email" => $email,
						"telefono" => $telefono,
						"nrocliente" => $nrocliente,
						"categoria_error" => $categoria_error,
						"descripcion_error" => $objCom->treatStr($request->descripcion_error),
						"canal_modulo" => $objCom->treatStr($request->modulo_canal),
						"fecha_hora_consulta" => $objCom->treatStr($request->fecha_hora_consulta),
						"nombre_archivo" => $objCom->treatStr($request->nombre_archivo),
						"mensaje_error" => $objCom->treatStr($request->mensaje_error),
						"sku" => $objCom->treatStr($request->sku),

					];
					break;

					case 'DEMARMENV':
					$parametros = [
						"nombre" => $nombre,
						"documento" => $documento,
						"tipo_documento" => $tipo_documento,
						"calle" => $calle,
						"localidad" => $localidad,
						"cp" => $cp,
						"provincia" => $provincia,
						"email" => $email,
						"telefono" => $telefono,
						"nrocliente" => $nrocliente,
						"nrocliente_tn" => $objCom->treatStr($request->nrocliente_tn),
						"fecha_pedido" => $objCom->treatStr($request->fecha_pedido),
						"fecha_despacho" => $objCom->treatStr($request->fecha_despacho),
						"fecha_armado_real" => $objCom->treatStr($request->fecha_armado_real),
						"severidad" => $objCom->treatStr($request->severidad),
						"demora_calculada" => $objCom->treatStr($request->demora_calculada),
						"motivo_demora" => $objCom->treatStr($request->motivo_demora),
					];
					break;

					case 'DIFFARMENVI':
						$severidad=null;
						$result = DB::select('EXEC SP_WEB_SKU_AMC @accion = ?, @sku = ?, @cliente = ?', ['EXISTE_SKU_TN', $sku, $request->nrocliente_tn]);
				$existeSku = $result[0]->existe ?? 0;
				if ($existeSku != 1) {
					$severidad .= "SKU no perteneciente a la orden";
				}
						$calculo_diferencia = $this->calculo_diferencia_stock($cantidad_sistema, $cantidad_declarada);
						$parametros = [
							"nombre" => $nombre,
							"documento" => $documento,
							"tipo_documento" => $tipo_documento,
							"calle" => $calle,
							"localidad" => $localidad,
							"cp" => $cp,
							"provincia" => $provincia,
							"email" => $email,
							"telefono" => $telefono,
							"asunto" => $objCom->treatStr($request->asunto),
							"mensaje" => $objCom->treatStr($request->mensaje),
							"sku" => $objCom->treatStr($request->sku),
							"nrocliente" => $nrocliente,
							"cantidad_sistema" => $cantidad_sistema,
							"cantidad_declarada" => $cantidad_declarada,
							"diferencia_absoluta" => $calculo_diferencia['diferencia_absoluta'],
							"diferencia_porcentual" => $calculo_diferencia['diferencia_porcentual'],
							// "descripcion_adicional" => $objCom->treatStr($descripcion_adicional),
							"fecha_comparacion" => $objCom->treatStr($fecha_comparacion),
							"severidad" => $severidad
						];
						break;

					default:
						$parametros = [];
						break;
				}

				$parametros["asunto"] = $objCom->treatStr($asunto);
				try {
					\Mail::to($email_destino)->send(new EmailSendReclamoFF($parametros, $attachments));
					$mensaje = "Tu reclamo ha sido iniciado con &eacute;xito.<br>" . $objCom->treatStr($request->nombre) . ", nuestros operadores recibieron tu solicitud y estaremos comunic&aacute;ndote la resoluci&oacute;n por correo electr&oacute;nico lo antes posible.<br>Gracias!<input type='hidden' value='TODOOK' />";
					$perror = 0;
				} catch (\Exception $e) {
					dd($e->getMessage());
					CustomLogger::logError(320, "Error al enviar correo: " . $e->getMessage());
					$mensaje = "Error al intentar procesar tu solicitud, por favor intentalo en unos instantes.";
					$perror = 1;
				}
				if (!empty($attachments)) {
					foreach ($attachments as $attach) {
						if (isset($attach['file']) && File::exists($attach['file'])) {
							File::delete($attach['file']);
						}
					}
				}
			}
		}
		$extradata = array("size" => "LARGE");
		$esreadonly = "";
		if (Auth::user()) {
			$esreadonly = " disabled ";
		}
		$redir = "";
		if ((isset($request->redir)) && ($request->redir != "")) {
			$redir = $request->redir;
		}
		$asuntoreadonly = "";
		if ((isset($request->asuntoreadonly)) && ($request->asuntoreadonly != "")) {
			$asuntoreadonly = $request->asuntoreadonly;
		}

		return view('formularios-reclamo.reclamosformff', [
			'msg' => $mensaje,
			'modals' => $objCom->getModals("", $extradata),
			'nombre' => $objCom->cleanLine($request->nombre),
			'email' => $objCom->cleanLine($request->email),
			'telefono' => $objCom->cleanLine($telefono),
			'cod_area' => $objCom->cleanLine($codigo_area),
			'calle' => $objCom->cleanLine($request->calle),
			'localidad' => $objCom->cleanLine($request->localidad),
			'cp' => $objCom->cleanLine($request->cp),
			'provincia' => $objCom->cleanLine($request->provincia),
			'tipo_documento' => $objCom->cleanLine($request->tipo_documento),
			'tipo_documento_codigo' => $objCom->cleanLine($request->tipo_documento_codigo),
			'documento' => $objCom->cleanLine($request->documento),
			'asunto' => $objCom->cleanLine($request->asunto),
			'id_asunto' => $objCom->cleanLine($request->id_asunto),
			'nroCliente' => $nrocliente,
			'perror' => $perror,
			'esreadonly' => $esreadonly,
			'redir' => $redir,
			'asuntoreadonly' => $asuntoreadonly
		]);
	}

	public function calculo_diferencia_stock($cantidad_sistema, $cantidad_declarada)
	{
		$dif_abs = abs($cantidad_sistema - $cantidad_declarada);

		if ($cantidad_sistema != 0) {
			$dif_pct = ($dif_abs / $cantidad_sistema) * 100;
		} else {
			$dif_pct = null;
		}

		return [
			'diferencia_absoluta' => $dif_abs,
			'diferencia_porcentual' => $dif_pct !== null ? round($dif_pct, 2) : null
		];

	}

	public function consulta_stock_sku(Request $request)
	{
		$objCom = new comunesController();
		$res_usr = $objCom->devolverPadreWS();
		$NRO_CLIENTE = $res_usr->extradata->nroCliente;
		$consultastock = new \App\Http\Controllers\FulfillmentController();

		$sku = $request->get('sku');

		try {
			$materialesSAP = $consultastock->cMaterial('C', $NRO_CLIENTE);

			$resultado = null;
			foreach ($materialesSAP as $material) {
				if ($material['sku'] === $sku) {
					$disponible = (float) $material['disponible'];
					$comprometido = (float) $material['comprometido'];
					$total = $disponible + $comprometido;

					$resultado = [
						'disponible' => $disponible,
						'comprometido' => $comprometido,
						'total' => $total,
					];
					break;
				}
			}
			return response()->json($resultado);
		} catch (\Exception $e) {
			return response()->json(['error' => 'Error al consultar el stock del SKU.'], 500);
		}
	}
}
?>