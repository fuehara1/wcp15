<?php
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
use App\Http\Controllers\FranquiciaController;
use App\Http\Controllers\InternacionalesController;
use Illuminate\Http\Request;
use App\Envios;
use App\User;
use App\WebService;
use App\Parametros;
use App\Promocion;
use App\Popups;
use App\Http\Controllers\ParametroController;
use App\Http\Controllers\contactController;
use App\EstadosPedidos;
use App\EstadosEnvios;
use App\MediosDePago;
use App\Http\Controllers\comunesController;
use App\Http\Controllers\PopupsController;
use App\DatosAdicionales;
use App\Http\Controllers\EnviosController;
use App\Http\Controllers\BusquedaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SucursalesController;
use App\Http\Controllers\regisAdicController; /*  */
use App\Http\Controllers\LockerPudoController;
use App\Http\Controllers\SubirArchivosController;
use App\Http\Controllers\WSController;
use App\Http\Controllers\FacturaController; // @DEPRECATED
use App\Http\Controllers\SPSDecidirController;
use App\Http\Controllers\CaptchaController;
use App\Http\Controllers\MailingController;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\SuiteApiController;
use App\Http\Controllers\reporteNumeroOfertaController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\AdminFranquiciasController;
use App\Http\Controllers\AdminCuitController;
use App\Http\Controllers\BajaController;

use App\Http\Controllers\PickUPController;
use App\Http\Controllers\MergePDFController;
use App\Http\Controllers\RotuloController;

use App\Http\Controllers\CronController;
use App\Http\Controllers\FulfillmentController;
use App\Http\Controllers\LockerPudoPruebaController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

use App\Http\Controllers\MercadoPagoController;


use App\Http\Controllers\RemoteLoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PuntoPaqarController;
use App\Http\Controllers\Cn22Controller;


Auth::routes();
/*
* @version 1.1.1
* @modifications
* GCar 		  - 2018-05-20 - Modificaciones varias ej form de reclamos y contacto
* GCar		  - 2018-05-28 - Se cambia una leyenda en resetemail
* GCar 		  - 2018-06-14 - Se agrega el parametro descripcion en getVistaReclamo
* GCar 		  - 2018-06-15 - Se agrega get locadidadesf para forzar el llenado.
* SPANTALEO   - 2018-07-02 - Listado consulta estado de pagos SPSDecidir.
* SPANTALEO   - 2018-07-11 - Listado consulta estado de Pedidos.
* SPANTALEO   - 2018-07-23 - Ajuste pagina de error APP_DEBUG personalizada.
* GCar 		  - 2018-08-16 - Se agrega reporte de usuarios
* SPANTALEO   - 2018-08-22 - Se elimino url de pruebas
* SPANTALEO   - 2018-10-18 - Se agrega anexo a terminos y condiciones
* GCar        - 2018-11-09 - Se agrega cod_area en contacto/ en get y post
* GCar        - 2018-12-06 - Se agrega checkcp
* SPANTALEO   - 2019-07-05 - Domicilio Pickup
* GCar		  - 2019-07-26 - Se agrega registerwelcome para el registro
* Jroclaw	  - 2020-11-12 - Impresion de rotulos, nueva seccion 
*/


/////////////////////////////////////////////////////////////////////////////////////////////
//ROUTES SIN PERMISOS////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////

// kb-165 - add route group.
Route::group(['prefix' => 'ecom'], function() {
    Route::get('pudo-reporte-excel-email', 'ECOM\PudoReporteExcelEmailController@enviar'); // kb-175 - add line.	
    Route::get('pudo-cron', 'ECOM\PudoNovedadesActualizaColectaController@setActualizaColecta');
	Route::get('pudo-cron/{tn}', function ( $tn ) {
	   $ecomPNA = new \App\Http\Controllers\ECOM\PudoNovedadesActualizaColectaController();	
       return $ecomPNA->setActualizaColectaPorTN($tn);
	});
});
// kb-165 - end

/*Terminos y condiciones*/
Route::get('/terminosycondiciones', function () {
    $sucursalesController = new SucursalesController;

    $provincias = $sucursalesController->provincias();

    $tipoDocumentos = RegisterController::getDocs();

    $rubros = RegisterController::getRubros();

    $datos_param = DB::table('GEN_PARAMETROS')->where('ID', '=', 'precio_oficio')->get();

    $promociones = Promocion::where('habilitado', 1)
    					->where('desde', '<=', date('Y/m/d'))
    					->where('hasta', '>=', date('Y/m/d'))
    					->get();

    

	return view('terminosycondiciones',[
        'valorOficio'=>$datos_param[0]->VALOR,
        'provincias' => $provincias,
        'tipoDocumentos' => $tipoDocumentos,
        'rubros' => $rubros,
        'promociones' => $promociones,
    ]);
})->name('terminosycondiciones');

Route::get('/infopaqarpymes', function () {
    return view('infopaqarpymes');
});
// Route::get('/info', function () { return view('info');}); // add line kb-144
Route::get('/info', function () { return redirect('message-home');}); // add line kb-144
/*Contacto*/
Route::get('/contacto', function () {
	$objCom = new comunesController();
		
	$nombre = "";
	$email = "";
	$calle = "";
	$localidad = "";
	$cp = "";
	$provincia = "";
	$tipo_documento = "";
	$tipo_documento_codigo = "";
	$documento = "";
	$esreadonly = "";
	
	if(Auth::user()){
		$usuario = $objCom->devolverPadreWS();

		$nombre = $usuario->extradata->razonSocial;
		$email = $usuario->extradata->email;
		$calle = $usuario->extradata->calle;
		$localidad = $usuario->extradata->LOCALIDAD;
		$cp = $usuario->extradata->CP;
		$provincia = $usuario->extradata->provincia;
		$tipo_documento = $usuario->extradata->indicadorCategoriaFiscal;
		$tipo_documento_codigo = $usuario->extradata->tipoDocumento;
		$documento = $usuario->extradata->nroIdentificacionFiscal;
		$esreadonly = " disabled ";
	}
	
    return view('contacto',
	[
		'modals'=>$objCom->getModals("", array("size"=>"LARGE")),
		'perror' => '',
		'msg'=>'',
		'esreadonly' => $esreadonly,
		'nombre'=>$nombre,
		'email'=>$email,
		'calle'=>$calle,
		'localidad'=>$localidad,
		'cp'=>$cp,
		'provincia'=>$provincia,
		'tipo_documento'=>$tipo_documento,
		'tipo_documento_codigo' => $tipo_documento_codigo,
		'documento'=>$documento,
		'telefono'=>'',
		'asunto'=>'',
		'mensaje'=>'',
		'cod_area' => '',
		'redir' => '',
		'asuntoreadonly' => ''
	]);
});
Route::post('/contacto', function (Request $request) {
	//dd($request->all());
	$objCom = new comunesController();
	$extradata = array("size"=>"LARGE");
	$esreadonly = "";	
	$nombre = "";
	$email = "";
	$calle = "";
	$localidad = "";
	$cp = "";
	$provincia = "";
	$tipo_documento = "";
	$tipo_documento_codigo = "";
	$documento = "";
	
	if(Auth::user()){
		$usuario = $objCom->devolverPadreWS();
		$nombre = $usuario->extradata->razonSocial;
		$email = $usuario->extradata->email;
		$calle = $usuario->extradata->calle;
		$localidad = $usuario->extradata->LOCALIDAD;
		$cp = $usuario->extradata->CP;
		$provincia = $usuario->extradata->provincia;
		$tipo_documento = $usuario->extradata->indicadorCategoriaFiscal;
		$tipo_documento_codigo = $usuario->extradata->tipoDocumento;
		$documento = $usuario->extradata->nroIdentificacionFiscal;
		$esreadonly = " disabled ";
	}
	$asunto = "";
	$redir = "";

	if ( (isset($request->redir)) && ($request->redir != "") ){
		$redir = $request->redir;
	}
	
	if ( (isset($request->asunto)) && ($request->asunto != "") ){
		
		$res = DB::table('MOTIVO_ENVIOS')->where('ID', '=', $request->asunto)->get();
		if (COUNT($res) > 0){
			$asunto = iconv("ISO-8859-1", "UTF-8",$objCom->treatStr($res[0]->DESCRIPCION));
		}
		
	}
	
	
    return view('contacto',
	[
		'modals'=>$objCom->getModals("",$extradata),
		'perror' => '',
		'msg'=>'',
		'esreadonly' => $esreadonly,
		'nombre'=>$nombre,
		'email'=>$email,
		'calle'=>$calle,
		'localidad'=>$localidad,
		'cp'=>$cp,
		'provincia'=>$provincia,
		'tipo_documento'=>$tipo_documento,
		'tipo_documento_codigo' => $tipo_documento_codigo,
		'documento'=>$documento,
		'telefono'=>'',
		'asunto' => $asunto,
		'mensaje'=>'',
		'cod_area'=>'',
		'redir' => $redir,
		'asuntoreadonly' => 'S'
		
	]);
});
/*Reclamos*/
Route::get('/reclamosform', function () {
	Route::auth();
	if( (Auth::user()) && (Auth::user()->can('reclamos')) ) {
		$user = Auth::user();
        $datos_adicionales = DatosAdicionales::datosAdicionales($user->id);
        // dd($datos_adicionales);
		$objCom = new comunesController();
		$param = array("size"=>"LARGE");
		$sucursalesController = new SucursalesController;
		$provincias = $sucursalesController->provincias();
		if($datos_adicionales->FullFilment === 1){
			$motivos = DB::table('MOTIVO_ENVIOS')->where('HABILITADO', '=', "1")->get();
		}else{
			$motivos = DB::table('MOTIVO_ENVIOS')->where('HABILITADO', '=', "1")->whereIn('USATN', [0, 1])->get();
		}
		
		$chatbot = ParametroController::getParametro('CHATBOT_VISIBLE');
		
		return view('reclamosform',	[
			'modals' => $objCom->getModals("0",$param),
			'motivos' => $motivos,
			'provincias' => $provincias,
			'msg' => '',
			'chatbot' => $chatbot
		]);

	} else 	{
				// return redirect('/login');
				// return redirect('/')->with('mensajewarning', 'Inicie sesión antes de iniciar un reclamo.');
				// return redirect('/')->with('mensajewarning', 'Inicie sesión antes de iniciar un reclamo.');
				return redirect('/');

			}
});
Route::post('/reclamos', function (Request $request) {
	Route::auth();
	//dd($request->all());
	if( (Auth::user()) && (Auth::user()->can('reclamos')) ) {
		
		$asunto = "";
		if ( (isset($request->asunto)) && ($request->asunto) ){
			
			$res = DB::table('MOTIVO_ENVIOS')->where('ID', '=', $request->asunto)->get();
			if (COUNT($res) > 0){
				$asunto = $res[0]->DESCRIPCION;
			}
			
		}
		
		$ctrlContacto = new contactController();
		return $ctrlContacto->getVistaReclamo($request->envio_id, "", "0", $asunto, "", "");
	} else 	{
				// return redirect('/login');
				return redirect('/');

			}
});
Route::post('/reclamosformff', ['middleware' => ['permission:reclamos'],'uses' =>'ReclamoFFController@index']);
Route::post('/reclamosend', ['middleware' => ['permission:reclamos'],'uses' =>'contactController@reclamosendff']);
Route::get('/buscar-stock-sku', 'contactController@consulta_stock_sku');
Route::post('contactosend', 'contactController@contactosend');
Route::post('/reclamossend', ['middleware' => ['permission:reclamos'],'uses' => 'contactController@reclamossend']);
Route::post('/solicitarBaja', ['middleware' => ['permission:reclamos'], 'uses' => 'contactController@solicitarBajaCuenta'])->name('baja.solicitar');

/*Regiones sin usar el web service, ya que este necesita un token*/
Route::get('/localidadesget/{prov_id}', function ( $prov_id ) {
	   $objsucu = new SucursalesController();	
       return $objsucu->localidadesDB($prov_id);
});
Route::get('/sucursalesget/{prov_id}/{loc_id}/{tipo}', function ( $prov_id , $loc_id, $tipo) {
	   $objsucu = new SucursalesController();	
       return $objsucu->sucursalesDB($prov_id, $tipo, $loc_id);
});


Route::get('/sucursales-locker/{prov_id}/{loc_id}/{tipo}', function ( $prov_id , $loc_id, $tipo) {
		$objsucu = new SucursalesController();	
        return $objsucu->sucursalesLockersAle($prov_id, $loc_id, $tipo);
});


/*Servicios +*/
Route::get('/puntopaqar', 'PuntoPaqarController@form');
Route::post('/puntopaqar', 'PuntoPaqarController@post');
Route::post('enviarMailPuntoPaqar', 'PuntoPaqarController@enviarMail');

Route::get('/puntocorreo', function () {

    $sucursalesController = new SucursalesController;
    $provincias = $sucursalesController->provincias();

	return redirect('message-home');
});

Route::post('/puntocorreo', function (Request $request) {

    $sucursalesController = new SucursalesController;
    $provincias = $sucursalesController->provincias();

    return view('puntocorreo',[
        'provincias' => $provincias
    ]);

});


Route::get('/puntocorreoeventos', function () {

    $sucursalesController = new SucursalesController;
    $provincias = $sucursalesController->provincias();

	return redirect('message-home');
});

Route::get('/micorreoeventos', function () {
	return redirect('message-home');});


Route::post('enviarmailgenerico', 'LockerPudoController@enviarMailGenerico');
Route::post('enviarmaileventos', 'EventosMiCorreoController@enviarMailEventos');


/*Faqs*/
Route::get('/faqs', function () {
    return view('faqs',registerDatos());
});
Route::post('resetpassword', 'UserController@ResetPassword');
Route::post('sendforgotmailcomunes', 'comunesController@sendforgotmail');
Route::post('sendforgotmail', 'UserController@sendforgotmail');
Route::post('resetforgotmail', 'UserController@resetforgotmail');
Route::get('resetemail/{token}', function($token) {
	Route::auth();
	if(Auth::user()){
		Auth::logout();
	}
	
	if((isset($token)) && ($token != "")) {
		$email = "";
		$passresets = DB::table('password_resets')->where('token', '=', $token)->get();
		if (COUNT($passresets) > 0){
			$email = $passresets[0]->email;
		}
		return view('auth.passwords.reset', [
			'token' => $token,
			'email' => $email,
			'botonreseteo' => 'Reiniciar contrase&ntilde;a',
			'leyendaform' => 'Recupero de contrase&ntilde;a'
		]);
	} else {
		return View::make('errors.404');
	}
});

Route::get('activatesubuser/{token}', function($token) {
	Route::auth();
	if(Auth::user()){
		Auth::logout();
	}
	
	if( (isset($token)) && ($token != "") ){
		$email = "";
		$passresets = DB::table('password_resets')->where('token', '=', $token)->get();
		if (COUNT($passresets) > 0){
			$email = $passresets[0]->email;
		}
		return view('auth.passwords.reset', 
						[ 'token' => $token,
						  'email' => $email,
						  'botonreseteo' => 'Crear',
						  'leyendaform' => 'Crear contrase&ntilde;a para usuario'
						]
					);
	}else{
		return View::make('errors.404');
	}
});


Route::get('reactivate', 'ReactivateController@index');
Route::post('reactivar', 'ReactivateController@reactivarCuenta');
Route::get('logout', 'Auth\LoginController@logout');
//SE OBTIENE UN CAPTCHA POR AJAX 
Route::post('/getcaptcha', function () {
	$html = \App\Http\Controllers\CaptchaController::iniciar();
	return $html;
});


//Route::get('/', function() {
  	//return Redirect::to("/inicio/index.html");
  	//return Redirect::to("/inicio/index.php");
	//return view('inicio');
//})->name('inicio');


Route::get('/','InicioController@index')->name('inicio');

Route::get('/logueado','UserController@quienEstaLogueado');
/*Route::get('errorpeticion', function() {return View::make('errors.tokenmismatch');});*/
Route::get('errorpeticion-ok', function() {
	return view('sesion_expirada',registerDatos());
//	return redirect("/login")->with('warning', 'Por cuestiones de seguridad su sesión ha expirado.');
});
Route::get('sesion-expirada', function () {		
		return view('sesion_expirada',registerDatos());
});
Route::get('/app', function () {
	$tienedatos = false;
	if( Auth::id() && Session::get('ws-token') == null){   
		$ws = new WSController(); 		
		$url = WSController::getWS('validUserPass');
		$datos = array("user" => Auth::user()->email, "pass" => Auth::user()->password ); 
		$ws->getToken($url, $datos, "POST");
		$token = Session::get('ws-token');
		if( $token ){
				if ( (isset($token->cod)) && ($token->cod == 2) ){
					Auth::logout();
					return redirect('/')->with('warning', 'Credenciales inválidas.');
				}
				if ( (isset($token->cod)) && ($token->cod == 1) ){
					Auth::logout();
					return redirect('/')->with('warning', 'Por favor volvé a intentar en unos minutos.');
				}
		}		
		
	}		
	if( Auth::id() ){
		$tienedatos = \App\Http\Controllers\datosAdicController::tieneDatos() ;
	} else {
		return view('/welcome');
	}
	if ( ! $tienedatos ) return  redirect('/home');
    return view('welcome');
});
Route::get('/appwelcome', function () {	
    return view('welcome',[ 'mensajeregistro' => "Te enviamos un correo electrónico para que puedas activar tu cuenta.\nRecordá revisar la carpeta de spam o correo no deseado." ]);
});
Route::get('/registerwelcome', function () {	
    return view('welcome',[ 'registersend' => 'OK', 'mensajeregistro' => "Te enviamos un correo electrónico para que puedas activar tu cuenta.\nRecordá revisar la carpeta de spam o correo no deseado." ]);
});
/*
 * activation
 */
Route::get('user/activation/{token}', 'Auth\RegisterController@activateUser')->name('user.activate');
Route::get('/home', 'HomeController@index')->name('home'); //NO CAMBIAR, PREGUNTAR GCAR (LA HOME TIENE QUE IR SIEMPRE TODO USUARIO SIN DATOS DE FACT)
Route::get('datosadicreq', 'HomeController@index')->name('home');
// Route::get('datosadicpadre', function () { return view('datosadicpadre');});
Route::get('datosadicpadre', function () {return redirect('message-home');});
Route::get('/metricas',['uses' => 'EnviosController@conseguirTotalizado']);
Route::get('/leernovedades','NewsController@leerNovedades');
Route::get('/captcha', 'CaptchaController@iniciar');
Route::get('/desuscribirmemailing', 'MailingController@desuscribir');

/*Show provincias*/
Route::get('/provincias', function () {
       return  SucursalesController::provincias();
});
/*Show localidades*/
Route::get('/localidades/{prov_id}', function ( $prov_id ) {
       return  SucursalesController::localidades($prov_id);
});

Route::post('/localidades/{prov_id}', function ( $prov_id ) {
       return  SucursalesController::localidades($prov_id);
});


/*Show localidades forzado para limpiar el memcached por provincia*/
Route::get('/localidadesf/{prov_id}', function ( $prov_id ) {
       return  SucursalesController::localidades($prov_id, true);
});
/*Show sucursales*/
Route::get('/sucursales/{prov_id}/{loc_id}/{tipo}/', function ( $prov_id , $loc_id, $tipo) {
       return  SucursalesController::sucursales($prov_id, $loc_id, $tipo);
});

Route::get('/cpOrigen/{cpOrigen}', function ( $cpOrigen) {
	return  EnviosController::cpOrigen( $cpOrigen);
});

Route::get('/cpDestino/{cpDestino}', function ($cpDestino) {
	return  EnviosController::cpDestino( $cpDestino);
});

//RUTA PARA OBTENER LOS PRODUCTOS
// Route::post('/tipoProducto', ['middleware' => ['permission:envios'],'uses' => 'LockerPudoPruebaController@tipoProducto']);
Route::get('/tipoProducto/{cpOrigen}/{cpDestino}/{esFulfillment?}', function ($cpOrigen, $cpDestino, $esFulfillment = null) {
    return EnviosController::tipoProductos($cpOrigen, $cpDestino, $esFulfillment);
});
Route::get('/busqueda', function(){
		Route::auth();
		if( Auth::user()){ 
			return BusquedaController::buscar();
		}else{
			return BusquedaController::buscarNoLogueado();
		}	
});
/* kb-156 - add ruta */
Route::get('/sucursales-pudo/{prov_id}/', function ( $prov_id ) {
	return LockerPudoController::getSucursales($prov_id);
});

Route::get('/sucursales-pudos/{prov_id}/{suc_tipo}', function ( $prov_id,$suc_tipo ) {
	return LockerPudoController::getSucursalesEntrega($prov_id,$suc_tipo);
});

/* --------------------- solo se usa para la prueba de lockers -------------------------------- */

Route::get('/sucursales-pudo-locker/{prov_id}/', function ( $prov_id ) {
    return LockerPudoController::getSucLockers($prov_id,1);
});
 


/* kb-156 - add ruta */

Route::get('/sucursales-pudo-lock/{prov_id}/', function ( $prov_id ) {
    return LockerPudoController::getSucursales($prov_id,1);
});


/* end kb-156 */
/* kb-164 - add ruta */
Route::get('/locker-pudo/{alto}/{largo}/{ancho}/', function ( $alto, $largo, $ancho ) {
	return LockerPudoController::validateLocker($alto, $largo, $ancho);
});
/* end kb-164 */

/////////////////////////////////////////////////////////////////////////////////////////////
//END ROUTES SIN PERMISOS////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////


/////////////////////////////////////////////////////////////////////////////////////////////
//ROUTES CON PERMISOS////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////


/*Excel*/
//Route::get('importExport', ['middleware' => ['permission:importarenvios'], 'uses' => 'WCPExcelController@importExport']);

// Route::get('/importExport', ['middleware' => ['permission:importarenvios'],'uses' => 'EnviosMasivosController@importExport']);  
Route::get('/importExport',  function () { return redirect('message-home');});
Route::post('importExcel', ['middleware' => ['permission:importarenvios'], 'uses' => 'EnviosMasivosController@importExcel'] );
Route::get('pub_provincias', ['middleware' => ['permission:importarenvios'], 'uses' =>  'EnviosMasivosController@getProvinciasPlano']);
Route::get('pub_sucursales', ['middleware' => ['permission:importarenvios'], 'uses' =>  'EnviosMasivosController@getSucurcalesPlano']);
Route::post('getrotulo',['middleware' => ['permission:rotulo'], 'uses' => 'RotuloController@getRotulo']);

//SUB USUARIOS
Route::get('addsubuser'        ,['middleware' => ['permission:edit_sub_user'], 'uses' => 'SubUserController@form']       );
Route::post('subuserset'       ,['middleware' => ['permission:edit_sub_user'], 'uses' => 'SubUserController@set']        );
Route::get('getsubusers'       ,['middleware' => ['permission:edit_sub_user'], 'uses' => 'SubUserController@get']        );
Route::post('subuseractiva'    ,['middleware' => ['permission:edit_sub_user'], 'uses' => 'SubUserController@activa']     );
Route::post('subuserdesactiva' ,['middleware' => ['permission:edit_sub_user'], 'uses' => 'SubUserController@desactiva']  );
Route::post('subusercambiarol' ,['middleware' => ['permission:edit_sub_user'], 'uses' => 'SubUserController@cambiarrol'] );
Route::post('subuserresend'    ,['middleware' => ['permission:edit_sub_user'], 'uses' => 'SubUserController@resend']     );

Route::group(['prefix' => 'admin', 'middleware' => ['permission:settings']], function() {
    Route::get('/', 'AdminController@welcome');
    Route::get('/manage', ['middleware' => ['permission:settings'], 
                                 'uses' => 'AdminController@manageAdmins']);
});
Route::post('/getDataByCUIT', ['middleware' => ['permission:datosadicionales'], 'uses' =>  'HomeController@getDataByCuit']); // add 2018-02-02 - sp2.
Route::group(['middleware' => ['web']], function () {
				//Valida si el usuario esta logueado
				$userController = new \App\Http\Controllers\UserController();	
				$userController->loginCheck();
				Route::auth();
				 Route::get('/dashboard', 'DashboardController@index')->name('dashboard');
				 Route::post('/recupero', 'DashboardController@recupero')->name('recupero');
				Route::get('/message-home', 'MessageHomeController@index')->middleware('modo:1')->name('message-home'); // add kb-132, agrego middleware
				Route::get('/estadisticas', ['middleware' => ['permission:estadisticas'], 'uses' =>  'DashboardController@mostrarEstadistica']);
});
Route::get('/recupero', 'DashboardController@recupero')->name('recupero');
Route::get('/recuperotn', 'EnviosController@recupero_tn')->name('recuperotn');

Route::middleware(['franquicias', 'modo:0'])->group(function () {
	Route::get('/franquicias/checkout', ['middleware' => ['permission:envios'],'uses' => 'FranquiciaController@checkoutFranquicias']);
	Route::get('/franquicias/payment', ['middleware' => ['permission:pedidos'],'uses' => 'FranquiciaController@payment']);
});
//Envios
Route::group(['middleware' => ['web']], function () {	
	Route::get('/altaMasiva', ['middleware' => ['permission:envios'], function () {
		return view('altaMasiva');
	}])->name('altaMasiva');
	// Route::get('/franquicias', ['middleware' => ['permission:envios'], function () {
	// 	return view('franquicias');
	// }])->name('franquicias');


	Route::middleware(['modo:0', 'franquicias'])->group(function () {
		Route::get('/franquicias', ['middleware' => ['permission:envios'],'uses' => 'FranquiciaController@cargaFranquicias']);
		Route::post('/franquicias', ['middleware' => ['permission:envios'],'uses' => 'FranquiciaController@altaFranquicias']);
		Route::get('/franquicias/pendientes', ['middleware' => ['permission:envios'],'uses' => 'FranquiciaController@franquiciasPendientes']);
		Route::post('/franquicias/pendientes', ['middleware' => ['permission:envios'],'uses' => 'FranquiciaController@franquiciasPendientesFiltro']);
		Route::post('/franquicias/pagados', ['middleware' => ['permission:envios'],'uses' => 'FranquiciaController@franquiciasPagadosFiltro']);
		Route::get('/franquicias/pagados', ['middleware' => ['permission:envios'],'uses' => 'FranquiciaController@franquiciasPagados']);
		// Route::get('/franquicias/pagados',  function () { dd('hola');});
		Route::post('/franquicias/pagados/cancelar', ['middleware' => ['permission:envios'],'uses' => 'FranquiciaController@cancelarFranquicia']);
		Route::get('/franquicias/capacitaciones-y-asistencia', ['middleware' => ['permission:envios'],'uses' => 'FranquiciaController@asistencia']);
		Route::get('/franquicias/detalles-facturacion', ['middleware' => ['permission:envios'],'uses' => 'FranquiciaController@detallesFacturacion'])->name('franquicias.detalles-facturacion');
		Route::get('/franquicias/detalles-facturacion-actual', ['middleware' => ['permission:envios'],'uses' => 'FranquiciaController@detallesFacturacionActual'])->name('franquicias.detalles-facturacion-actual');
		Route::post('/franquicias/detalles-facturacion-actual/obtenerPedidos', ['middleware' => ['permission:envios'],'uses' => 'FranquiciaController@obtenerPedidos'])->name('franquicias.obtenerPedidos');
		Route::post('/franquicias/detalles-facturacion-actual/descargar-documento/{pedidoId}', ['middleware' => ['permission:envios'],'uses' => 'FranquiciaController@descargarDocumento'])
    ->name('descargar.documento');
		Route::get('/franquicias/{servicio}', ['middleware' => ['permission:envios'],'uses' => 'FranquiciaController@franquiciasPendienteFiltroSelect']);
		Route::post('/franquicias/pendientes/eliminar', ['middleware' => ['permission:envios'],'uses' => 'FranquiciaController@eliminarFranquicias']);
		Route::post('/franquicias/checkout', ['middleware' => ['permission:envios'],'uses' => 'FranquiciaController@checkoutFranquicias']);
		Route::post('/franquicias/spsdecidir/form', ['middleware' => ['permission:pedidos'],'uses' => 'FranquiciaController@paymentFormularioPagoDecidir']);
		Route::post('/franquicias/spsdecidir/pago', ['middleware' => ['permission:pedidos'],'uses' => 'FranquiciaController@ejecucionDePago']);
		Route::post('/franquicias/mercadopago/form', ['middleware' => ['permission:pedidos'],'uses' => 'FranquiciaController@paymentFormularioPagoMP']);
		Route::post('/franquicias/mercadopago/status', ['middleware' => ['permission:pedidos'],'uses' => 'MercadoPagoController@paymentCallbackFranquicias']); 					// kb-61
		Route::get('/franquicias/mercadopago/status', ['middleware' => ['permission:pedidos'],'uses' => 'MercadoPagoController@paymentCallbackFranquicias']); 
		Route::get('/franquicias/mercadopago/payment',  ['middleware' => ['permission:pedidos'],'uses' => 'MercadoPagoController@paymentFranquicias']);	
		Route::post('/franquicias/recupero', ['middleware' => ['permission:envios'],'uses' => 'FranquiciaController@recuperoFranquicias']);
		Route::get('/franquicias/saldo/form', ['middleware' => ['permission:pedidos'],'uses' => 'FranquiciaController@saldoForm'])->name('saldoformfranquicias'); 
		Route::post('/franquicias/cuentacorriente/pago', ['middleware' => ['permission:pedidos'],'uses' => 'FranquiciaController@cuentaCorrienteForm'])->name('cuentaCorrienteformfranquicias'); 
		Route::post('/franquicias/cuentacorriente/payment',  ['middleware' => ['permission:pedidos'],'uses' => 'FranquiciaController@paymentCuentaCorriente']); 	
		Route::post('/franquicias/noCotiza',  ['middleware' => ['permission:pedidos'],'uses' => 'FranquiciaController@noCotizaForm']); 	
		// Route::post('/franquicias/capacitaciones-y-asistencia', ['middleware' => ['permission:envios'],'uses' => 'FranquiciaController@capacitaciones']);
		// Route::post('/franquicias/toggle', ['middleware' => ['permission:pedidos'],'uses'=> 'FranquiciaController@toggleModo']);																// kb-144
	});

	Route::middleware(['admin.franquicia'])->group(function () {
		Route::get('/admin/franquicias', ['middleware' => ['permission:controltotal'],'uses' => 'AdminFranquiciasController@obtenerFranquicias'])->name('admin.franquicias');;
		Route::post('/admin/franquicias', ['middleware' => ['permission:controltotal'],'uses' => 'AdminFranquiciasController@guardarFranquicia']);
		Route::get('/admin/buscar-usuarios', ['middleware' => ['permission:controltotal'],'uses' =>'AdminFranquiciasController@buscarUsuarios'])->name('admin.buscar-usuarios');

	});

	Route::get('/admin/cuit', ['middleware' => ['permission:admincuit'],'uses' => 'AdminCuitController@obtenerCUIT'])->name('admin.cuit');
	Route::post('/admin/cuit', ['middleware' => ['permission:admincuit'],'uses' => 'AdminCuitController@AgregarCUIT']);
	Route::post('/admin/cuit/delete', ['middleware' => ['permission:admincuit'], 'uses' => 'AdminCuitController@borrarCUIT'])->name('admin.cuit.delete');
    /**
     * Show envios Dashboard
     */
	Route::get('/ck_envio', ['middleware' => ['permission:envios'],'uses' => 'EnviosController@controlaEnvios']);
	Route::post('envios-del', ['middleware' => ['permission:envios'], 'uses' =>  'EnviosController@deleteEnvios']); 
	Route::post('envios-archiva', ['middleware' => ['permission:envios'], 'uses' =>  'EnviosController@archivaEnvios']);
	Route::post('envios-activa', ['middleware' => ['permission:envios'], 'uses' =>  'EnviosController@activaEnvios']);
	Route::auth();
	Route::get('/envio',  ['middleware' => ['permission:envios'], function(){return redirect('/envioCla');}])->name('envio');

	Route::get('/envioCla', ['middleware' => ['permission:envios'], 'uses' => 'EnviosController@cargaEnvioCla'])->name('envioCla');
	Route::get('/emCla', function () {
		return view('mcr/envios_masivo_temporal');
	});
	Route::post('/getCoordenadas', ['middleware' => ['permission:envios'], 'uses' =>  'EnviosController@getCoordenadas']);
	Route::post('/valNEpreimpo', ['middleware' => ['permission:envios'], 'uses' => 'EnviosController@valNEpreimpo']);
	Route::post('/guardarMedidasFrecuentes', ['middleware' => ['permission:envios'], 'uses' => 'EnviosController@guardarMF']);
	Route::post('/modificarMedidasFrecuentes', ['middleware' => ['permission:envios'], 'uses' => 'EnviosController@modificarMF']);
	Route::post('/eliminarMedidasFrecuentes', ['middleware' => ['permission:envios'], 'uses' => 'EnviosController@eliminarMF']);
	
	Route::post('/consultarSO', ['middleware' => ['permission:envios'], 'uses' => 'EnviosController@consultarSO']);
	Route::get('/envio03', ['middleware' => ['permission:envios'], 'uses' => 'EnviosController@cargaEnvio03']);

	Route::get('/envio/{id}', ['middleware' => ['permission:envios'], 'uses' => 'EnviosController@traerEnvio']);
	Route::post('/envioAdicional', ['middleware' => ['permission:envios'], 'uses' => 'EnviosController@datoAdicionalSucursal']);
	Route::post('/consultaActivado', ['middleware' => ['permission:envios'], 'uses' => 'EnviosController@verificarActivacion']);
	Route::get('/datoSucAdic/{sucursal}', ['middleware' => ['permission:envios'], 'uses' => 'datosAdicController@datoAdicionalSucursal']);
	Route::put('/envio/{id}', ['middleware' => ['permission:envios'], 'uses' => 'EnviosController@actualizarEnvio']);
	Route::put('/fulfillment/envio/{id}', ['middleware' => ['permission:envios'], 'uses' => 'EnviosController@fulActualizarEnvio']);
	Route::get('/detalleenvio/{id}', ['middleware' => ['permission:envios'], 'uses' => 'EnviosController@consultarEnvio']);
	Route::post('/envio', ['middleware' => ['permission:envios'], 'uses' =>  'EnviosController@guardaEnvio']);
	Route::post('/guardarPedido', ['middleware' => ['permission:envios'], 'uses' =>  'EnviosController@guardaEnvioCla']);
	Route::get('/duplicarenvio', ['middleware' => ['permission:envios'], 'uses' => 'EnviosController@duplicarEnvio']);

	Route::post('/reenvio', ['middleware' => ['permission:envios'],'uses' =>  'EnviosController@reenviar'])->name('reenviar');


	// Oficios Judiciales
    // Route::get('/ck_oficiosjudiciales', ['middleware' => ['permission:envios'],'uses' => 'OficiosController@controlaEnvios']);
    Route::get('/ck_oficiosjudiciales', function () { return redirect('message-home');});
    Route::post('oficiosjudiciales-del', ['middleware' => ['permission:envios'], 'uses' =>  'OficiosController@deleteEnvios']);
    Route::post('oficiosjudiciales-archiva', ['middleware' => ['permission:envios'], 'uses' =>  'OficiosController@archivaEnvios']);
    Route::post('oficiosjudiciales-activa', ['middleware' => ['permission:envios'], 'uses' =>  'OficiosController@activaEnvios']);
    Route::auth();
    Route::get('/oficiosjudiciales', ['middleware' => ['permission:envios'],'uses' => 'OficiosController@cargaEnvio']);
    Route::get('/oficiosjudiciales/{id}', ['middleware' => ['permission:envios'],'uses' => 'OficiosController@traerEnvio']);
    Route::put('/oficiosjudiciales/{id}', ['middleware' => ['permission:envios'],'uses' => 'OficiosController@actualizarEnvio']);
    Route::get('/detalleoficiosjudiciales/{id}', [ 'middleware' => ['permission:envios'], 'uses' => 'OficiosController@consultarEnvio' ]);
    Route::post('/oficiosjudiciales', ['middleware' => ['permission:envios'],'uses' =>  'OficiosController@guardaEnvio']);
    Route::get('/duplicaroficiosjudiciales', ['middleware' => ['permission:envios'],'uses' => 'OficiosController@duplicarEnvio']);

	// Telegramas
    // Route::get('/ck_oficiosjudiciales', ['middleware' => ['permission:envios'],'uses' => 'OficiosController@controlaEnvios']);
    Route::post('oficiosjudiciales-del', ['middleware' => ['permission:envios'], 'uses' =>  'OficiosController@deleteEnvios']);
    Route::post('oficiosjudiciales-archiva', ['middleware' => ['permission:envios'], 'uses' =>  'OficiosController@archivaEnvios']);
    Route::post('oficiosjudiciales-activa', ['middleware' => ['permission:envios'], 'uses' =>  'OficiosController@activaEnvios']);
    Route::auth();
    Route::get('/telegramas', ['middleware' => ['permission:envios'],'uses' => 'TelegramaController@cargaEnvio']);
    Route::get('/oficiosjudiciales/{id}', ['middleware' => ['permission:envios'],'uses' => 'OficiosController@traerEnvio']);
    Route::put('/oficiosjudiciales/{id}', ['middleware' => ['permission:envios'],'uses' => 'OficiosController@actualizarEnvio']);
    Route::get('/detalleoficiosjudiciales/{id}', [ 'middleware' => ['permission:envios'], 'uses' => 'OficiosController@consultarEnvio' ]);
    Route::post('/telegramas', ['middleware' => ['permission:envios'],'uses' =>  'TelegramaController@guardaEnvio']);
    Route::get('/duplicaroficiosjudiciales', ['middleware' => ['permission:envios'],'uses' => 'OficiosController@duplicarEnvio']);
	Route::get('/checkout_telegrama',  ['middleware' => ['permission:pedidos'], 'uses' => 'PedidosController@checkoutTelegrama']);
	Route::post('/checkout_telegrama',  ['middleware' => ['permission:pedidos'], 'uses' => 'PedidosController@checkoutTelegrama']);
	
	//Consultas
	//comento porque no va a estar mas en MC1.5 
	// Route::get('/listadoconsultas', ['middleware' => ['permission:envios_consultas'],'uses' => 'EnviosController@cargaListado'])->name('CONSULTAS');
	Route::post('/qlistadoget_consulta', ['middleware' => ['permission:envios_consultas_get'],'uses' => 'EnviosController@getListado'])->name('CONSULTAS');
	
	//Operaciones
	Route::get('/listadooperaciones', ['middleware' => ['permission:envios_operaciones'],'uses' => 'EnviosController@cargaListado'])->name('OPERACIONES');
	Route::post('/qlistadoget_operaciones', ['middleware' => ['permission:envios_operaciones_get'],'uses' => 'EnviosController@getListado'])->name('OPERACIONES');
	
	//Comprobantes
	Route::get('/listadocomprobantes', ['middleware' => ['permission:factura'],'uses' => 'EnviosController@cargaListado'])->name('COMPROBANTES');
	Route::post('/qlistadoget_comprobantes', ['middleware' => ['permission:factura'],'uses' => 'EnviosController@getListado'])->name('COMPROBANTES');
	
	//Seguimientos
	// Route::get('/listadoseguimientos', ['middleware' => ['permission:envios_seguimientos'],'uses' => 'EnviosController@cargaListado'])->name('SEGUIMIENTOS');
	Route::get('/listadoseguimientos', function () { return redirect('message-home');});
	Route::post('/qlistadoget_seguimiento', ['middleware' => ['permission:envios_seguimientos'],'uses' => 'EnviosController@getListado'])->name('SEGUIMIENTOS');
	//Movimientos de un envio
	Route::post('/consultarseguimiento', ['middleware' => ['permission:envios_seguimientos'],'uses' => 'EnviosController@getMovimientosEnvio']);
	
	//Archivados ANTIGUO
	//Route::get('/listadoarchivados', ['middleware' => ['permission:envios_archivados'],'uses' => 'EnviosController@cargaListado'])->name('ARCHIVADOS');
	//Route::post('/qlistadoget_archivados', ['middleware' => ['permission:envios_archivados'],'uses' => 'EnviosController@getListado'])->name('ARCHIVADOS');
	
	//Envios archivados
	// Route::get('/listadoenvarchivados', ['middleware' => ['permission:envios_archivados'],'uses' => 'EnviosController@cargaListado'])->name('ENVARCHIVADOS');
	Route::get('/listadoenvarchivados', function () { return redirect('message-home');});
	Route::post('/qlistadoget_envarchivados', ['middleware' => ['permission:envios_archivados'],'uses' => 'EnviosController@getListado'])->name('ENVARCHIVADOS');
	
	//Cancelados
	// Route::get('/listadocancelados', ['middleware' => ['permission:envios_cancelados'],'uses' => 'EnviosController@cargaListado'])->name('CANCELADOS');
	Route::get('/listadocancelados', function () { return redirect('message-home');});
	Route::post('/qlistadoget_cancelados', ['middleware' => ['permission:envios_cancelados_get'],'uses' => 'EnviosController@getListado'])->name('CANCELADOS');
	
	//Envios de los hijos del usuario padre
	Route::get('/listadochilds', ['middleware' => ['permission:envios_childs'],'uses' => 'EnviosController@cargaListado'])->name('ENVIOSCHILDS');
	Route::post('/qlistadoget_childs', ['middleware' => ['permission:envios_childs_get'],'uses' => 'EnviosController@getListado'])->name('ENVIOSCHILDS');	
	Route::post('/changechilds', ['middleware' => ['permission:changechilds'],'uses' => 'EnviosController@changeChilds']);

	//Grilla en Dashboard
	Route::post('/qlistadoget_consultadashboard', 'EnviosController@getListado')->name('CONSULTASDASHBOARD');
	
	//Grilla en form de reclamo cuando un motivo usa algun TN
	Route::post('/qlistadoget_reclamoform', 'EnviosController@getListado')->name('CONSULTARECLAMOS');
	
	//Limpieza de caches
	Route::get('/cleanZonas', ['middleware' => ['permission:data_cleancache_tmp_zonas'],'uses' => 'SucursalesController@clsZonas']);
	Route::get('/cleanPlantas', ['middleware' => ['permission:data_cleancache_sucursalesplanta'],'uses' => 'SucursalesController@clsPlantas']);
	Route::get('/cleanSucursales', ['middleware' => ['permission:data_cleancache_sucursales'],'uses' => 'SucursalesController@clsSucursales']);
	
    /**
     * Delete Task
     */
    Route::delete('/envio/{id}', function ($id) {
		
		if( (Auth::user()) && (Auth::user()->can('envios')) ) {
			//Valida si el usuario esta logueado
			$userController = new \App\Http\Controllers\UserController();	
			if($userController->loginCheck() == false){
				return redirect('/logout');
			}
			 
			$usu_id = Auth::id();
			$datoENV = DB::table('envios')->where([['id_user','=',$usu_id],['id','=', $id]])->get();
			
			if (COUNT($datoENV) > 0){
				Envios::findOrFail($id)->delete();
			}
			return redirect('/envio');
			
		}
		     
    });
	
    /**
     * Delete Task
     */
    Route::delete('/envio-masivo/{id}', function ($id) {
       
		if( (Auth::user()) && (Auth::user()->can('envios')) ) {
			
			//Valida si el usuario esta logueado
			$userController = new \App\Http\Controllers\UserController();	
			if($userController->loginCheck() == false){
				return redirect('/logout');
			}
		   
			$usu_id = Auth::id();
			$datoENV = DB::table('envios')->where([['id_user','=',$usu_id],['id','=', $id]])->get();
			
			if (COUNT($datoENV) > 0){
				Envios::findOrFail($id)->delete();
			}
			return redirect('/envio-masivo');
		
		}
			
    });
});

Route::post('/agregarmailing',['middleware' => ['permission:newsletter'],'uses' => 'MailingController@almacenar']);
Route::get('/mailing',['middleware' => ['permission:newsletter'],'uses' => 'MailingController@dibujaListaEmails']);
Route::post('/enviarmailing',['middleware' => ['permission:newsletter'],'uses' => 'MailingController@envioMasivo']);
Route::any('/ck_subirimagen',['middleware' => ['permission:newsletter'],'uses' => 'MailingController@ck_subirimagen']);
Route::any('/eliminarmailing',['middleware' => ['permission:newsletter'],'uses' => 'MailingController@eliminar']);
Route::get('/notificaciones', ['middleware' => ['permission:novedades'],'uses' =>'NewsController@dibujaListaNovedades']);
Route::post('/guardarnovedad', ['middleware' => ['permission:novedades'],'uses' =>'NewsController@guardar']);
Route::post('/eliminarnovedad', ['middleware' => ['permission:novedades'],'uses' =>'NewsController@eliminarnovedad']);
Route::get('/qaudit', ['middleware' => ['permission:auditoria'],'uses' => 'AuditController@form']);
Route::post('/qauditget', ['middleware' => ['permission:auditoriaget'],'uses' => 'AuditController@get']);

/*GESTION DE PERMISOS Y ROLES*/
Route::get('/adminpermisos', ['middleware' => ['permission:adminpermisos'],'uses' => 'UserController@formpermisos']);
Route::post('/adminpermisosset', ['middleware' => ['permission:adminpermisos'],'uses' => 'UserController@setpermisos']);
Route::post('/getpermissionbyrol', ['middleware' => ['permission:adminpermisos'],'uses' => 'UserController@getpermissionbyrol']);
Route::post('/setterpermisosbyrol', ['middleware' => ['permission:adminpermisos'],'uses' => 'UserController@setterpermisosbyrol']);
/*GESTION DE ROLES Y USUARIOS*/
Route::get('/adminroles', ['middleware' => ['permission:adminroles'],'uses' => 'UserController@formroles']);
Route::get('/buscar-usuario', ['middleware' => ['permission:adminroles'],'uses' => 'UserController@buscarUsuario']);
Route::post('/adminrolesset', ['middleware' => ['permission:adminroles'],'uses' => 'UserController@setroles']);
Route::post('/getrolbyuser', ['middleware' => ['permission:adminroles'],'uses' => 'UserController@getrolbyuser']);
Route::post('/setterrolbyuser', ['middleware' => ['permission:adminroles'], 'uses' => 'UserController@setterrolbyuser']);
//Reporte de usuarios 1.0.6
Route::get('/listadousuarios', ['middleware' => ['permission:reporte_usuarios'],'uses' => 'UserController@cargaReporteUsuario']);
Route::post('/qlistadoget_usuarios', ['middleware' => ['permission:reporte_usuarios'],'uses' => 'UserController@getReporteUsuario']);

//cancelar envio
Route::post('/cancelar-envio', ['middleware' => ['permission:cancelar'],'uses' =>'EnviosController@cancelarEnvio']);
Route::get('/cancelar-envios', ['middleware' => ['permission:cancelar'],'uses' =>'EnviosController@cancelarEnvioView']);

//FACTURAS 
//	@DEPRECATED
//Route::get('/facturas', 'FacturaController@index');
Route::get('/facturas/{nroLegalFactura}/{nroDocSAP}', ['middleware' => ['permission:factura'],'uses' => 'FacturaController@obtenerFacturas']);  
//Envios Masivos
Route::group(['middleware' => ['web']], function () {
	Route::auth();
	Route::get('/envio-masivo', ['middleware' => ['permission:importarenvios'], 'uses' => 'EnviosController@envioMasivo']);
});
/**
 * Add envios Pendientes masivo
 */
Route::get('/envio-pendiente-masivo/{id}', function ( $id) {
	if( (Auth::user()) && (Auth::user()->can('importarenvios')) ) {
		$envios = new Envios;		 
		$usu_id = Auth::id();	 
		$envios->where([['id_user','=',$usu_id],['id','=', $id]])->update(['id_estado' => 2]);
		return redirect('/envio-masivo');
	}
});
// Show pedido 
Route::get('/pedido', ['middleware' => ['permission:pedidos'],'uses' => 'PedidosController@index']);
// Show checkout 
Route::get('/checkout',  ['middleware' => ['permission:pedidos'], 'uses' => 'PedidosController@checkout']);
// Show checkout 
Route::post('/checkout',  ['middleware' => ['permission:pedidos'], 'uses' => 'PedidosController@checkout']);
Route::post('/checkoutSIE',  ['middleware' => ['permission:pedidos'], 'uses' => 'PedidosController@checkoutSIE']);
Route::get('/checkoutSIE',  ['middleware' => ['permission:pedidos'], 'uses' => 'PedidosController@checkoutSIE']);
Route::get('/paymentSIE',  ['middleware' => ['permission:pedidos'], 'uses' => 'PedidosController@paymentSIE']);


//Route::post('/cotizarNE',  ['middleware' => ['permission:pedidos'], 'uses' => 'PedidosController@cotizarNE']);
Route::post('/cotizarNE', ['uses' => 'PedidosController@cotizarNE']);

Route::post('/checkout_oficio',  ['middleware' => ['permission:pedidos'], 'uses' => 'PedidosController@checkoutOficio']);
Route::get('/checkout_oficio',  ['middleware' => ['permission:pedidos'], 'uses' => 'PedidosController@checkoutOficio']);
//Volver del review al checkout
Route::post('review/checkout',  ['middleware' => ['permission:pedidos'], 'uses' => 'PedidosController@reviewToCheckout']);

Route::post('review/checkout_oficio',  ['middleware' => ['permission:pedidos'], 'uses' => 'PedidosController@reviewToCheckoutOficio']);

Route::get('review/checkout_oficio',  ['middleware' => ['permission:pedidos'], 'uses' => 'PedidosController@reviewToCheckoutOficio']);

Route::get('review/checkout',  ['middleware' => ['permission:pedidos'], 'uses' => 'PedidosController@reviewToCheckout']);

// Show review 
Route::post('/review',  ['middleware' => ['permission:pedidos'],'uses' => 'PedidosController@review']);
// Show payment
Route::get('/payment',  ['middleware' => ['permission:pedidos'],'uses' => 'PedidosController@payment']);
// Show rechazo
Route::get('/rejected',  ['middleware' => ['permission:pedidos'], 'uses' => 'PedidosController@rechazado']);
//Route::get('/paymentDecidir',  ['middleware' => ['permission:pedidos'],'uses' => 'PedidosController@paymentDecidir']);
// Cancelar pedido
Route::get('/cancelar-pedido',  ['middleware' => ['permission:pedidos'],'uses' => 'PedidosController@cancelarPedido']);

/*
 * Saldo y Movimientos
 */
// Route::get('/saldo', ['middleware' => ['permission:user_saldo_movimientos'], 'uses' =>  'SaldoController@saldo']);
Route::get('/saldo', function () { return redirect('message-home');}); 
Route::get('getsaldo', ['middleware' => ['permission:user_saldo_movimientos'], 'uses' =>  'SaldoController@getSaldoAjax']);
Route::get('/saldomovimientos',     ['middleware' => ['permission:user_saldo_movimientos'],'uses' => 'SaldoController@formmovimientos'])->name('FORM');
Route::post('/saldomovimientosget', ['middleware' => ['permission:user_saldo_movimientos'],'uses' => 'SaldoController@formmovimientos'])->name('LISTADO');

//Comprobantes admin - kb-161
Route::get('/admin/listadocomprobantes', ['middleware' => ['permission:listado_pedidos'],'uses' => 'ReporteComprobantesAdminController@cargaListado'])->name('COMPROBANTES_ADMIN');
Route::post('/admin/qlistadoget_comprobantes', ['middleware' => ['permission:listado_pedidos'],'uses' => 'ReporteComprobantesAdminController@getListado'])->name('COMPROBANTES_ADMIN');

Route::get('/admin/listadoNumeroOferta', ['middleware' => ['permission:listado_pedidos'],'uses' => 'reporteNumeroOfertaController@cargaListado'])->name('reporteNumeroOferta');

Route::post('/admin/qlistadoget_numeroOferta', 'reporteNumeroOfertaController@getListado');
Route::get('saldo/modal', ['middleware' => ['permission:user_saldo_movimientos'], 'uses' =>  'SaldoController@modalSaldo']);								// kb-144

/*
 * add - kb-144 + kb-159
 * Cuenta Corriente Movimientos
 */
//Route::get('/saldo', ['middleware' => ['permission:user_saldo_movimientos'], 'uses' =>  'SaldoController@saldo']);
Route::get('getsaldoCC', ['middleware' => ['permission:user_saldo_movimientos'], 'uses' =>  'CuentaCorrienteController@getSaldoAjax']);								// kb-144
Route::post('cuentacorriente/pago', ['middleware' => ['permission:pedidos'],'uses' => 'CuentaCorrienteController@pago']);											// kb-144
Route::get('cuentacorriente/payment',  ['middleware' => ['permission:pedidos'],'uses' => 'CuentaCorrienteController@payment']); 									// kb-144
Route::get('cuentacorriente/movimientos', ['middleware' => ['permission:pedidos'],'uses' => 'CuentaCorrienteConsultaController@getListadoPagos']); 				// kb-144
Route::POST('cuentacorriente/consulta_result', ['middleware' => ['permission:pedidos'],'uses' => 'CuentaCorrienteConsultaController@getListadoPagosResultado']);	// kb-144
Route::POST('cuentacorriente/consulta_envios_result', ['middleware' => ['permission:pedidos'],'uses' => 'CuentaCorrienteConsultaController@getListadoPagosEnvios']);// kb-144
Route::get( '/admin/cuentacorriente/consulta', 						['middleware' => ['permission:listado_pedidos'],'uses' => 'PagosCuentaCorrienteController@getListado']);							// kb-159
Route::POST('/admin/cuentacorriente/consulta_result', 				['middleware' => ['permission:listado_pedidos'],'uses' => 'PagosCuentaCorrienteController@getListadoResultado']);					// kb-159
Route::POST('/admin/cuentacorriente/consulta_envios_result', 		['middleware' => ['permission:listado_pedidos'],'uses' => 'PagosCuentaCorrienteController@getListadoEnvios']); 						// kb-159
Route::POST('/admin/cuentacorriente/consulta_result_export_excel', 	['middleware' => ['permission:listado_pedidos'],'uses' => 'ReportePagoExcelController@getListadoPagosResultadoCuentaCorriente']);	// kb-159
/* end kb-144 */ 

/*
 * ABM WS
 */

/*Display All WS*/
Route::get('admin/ws', function () {
		Route::auth();
		$objCom = new comunesController();
		
	    if( (Auth::user()) && (Auth::user()->can('settings')) ) {     
			$ws = WebService::orderBy('created_at', 'asc')->get();
			return view('configuraciones.ws', 
			[
				'items' => $ws,
				'modals' => $objCom->getModals("0")
			]
			);
		}else{
			return redirect('/logout');
		}	
});
/**
 * ALTA/UPDATE WS
 */
Route::post('admin/ws', function (Request $request) {
	Route::auth();
    $validator = Validator::make($request->all(), [
        'ID' => 'required|max:50',
		'DESCRIPCION' => 'required|max:255',
		'VALOR' => 'required|max:255',
    ]);
	
    if ($validator->fails()) {
        return redirect('admin/ws')
            ->withInput()
            ->withErrors($validator);
    }
	if( (Auth::user()) && (Auth::user()->can('settings')) ) {
		
		$datos_ws = DB::table('WEB_SERVICES')->where('ID', '=', $request->ID)->get();
		$ws = new WebService;
		
		$objCom = new comunesController();
		$pID 			= $objCom->treatStr($request->ID);
		$pDESCRIPCION 	= $objCom->treatStr($request->DESCRIPCION);
		$pVALOR			= $objCom->treatStr($request->VALOR);
		
		if (COUNT($datos_ws) == 0){	
			
			$ws->ID 			= $pID;
			$ws->DESCRIPCION = $pDESCRIPCION;
			$ws->VALOR 		= $pVALOR;
			$ws->save();
			$objCom->auditar($request,Auth::user()->id, "created","admin\\ws",'{"accion":"ALTA","ID":"' . $pID . '","DESCRIPCION":"' . $pDESCRIPCION. '","VALOR":"' . $pVALOR . '"}');
			
		} else 	{
			
				$ws->where([['ID','=',$pID]])->update(['DESCRIPCION' => $pDESCRIPCION,'VALOR' => $pVALOR]);
				$objCom->auditar($request,Auth::user()->id, "updated","admin\\ws",'{"accion":"UPDATE","ID":"' . $pID . '","DESCRIPCION":"' . $pDESCRIPCION. '","VALOR":"' . $pVALOR . '"}');
				
				}

		return redirect('admin/ws');
		
	}	else	{
					return redirect('/logout');
				}
    
});
/*Delete An Existing WS*/
Route::delete('admin/ws/{id}', ['middleware' => ['permission:settings'], 'uses' => 'WSController@destroy']);

/*ABM PARAMETROS*/
/*MUESTRA LOS PARAMETROS*/
Route::get('admin/params', function () {		
		Route::auth();
		$objCom = new comunesController();
		
	    if( Auth::user() && Auth::user()->can('settings') ) {     
			$parametros = Parametros::orderBy('updated_at', 'asc')->get();
			return view('configuraciones.params', 
				[ 
					'items' => $parametros,
					'modals' => $objCom->getModals("0")
				]);
		}else{
			return redirect('/logout');
		}	
});
/*ALTA/UPDATE PARAMETROS*/
Route::post('admin/params', function (Request $request) {
	Route::auth();
    $validator = Validator::make($request->all(), [
        'ID' => 'required|max:50',
		'DESCRIPCION' => 'required|max:255',
		'VALOR' => 'required|max:512',
    ]);
	
    if ($validator->fails()) {
        return redirect('admin/params')
            ->withInput()
            ->withErrors($validator);
    }
	if( (Auth::user()) && (Auth::user()->can('settings')) ) {
		
		$datos_param = DB::table('GEN_PARAMETROS')->where('ID', '=', $request->ID)->get();
		$parametro = new Parametros;
		
		$objCom = new comunesController();
		$pID 			= $objCom->treatStr($request->ID);
		$pDESCRIPCION 	= $objCom->treatStr($request->DESCRIPCION);
		$pVALOR			= $objCom->treatStr($request->VALOR);
		
		if (COUNT($datos_param) == 0){
			
			$parametro->ID 			= $pID;
			$parametro->DESCRIPCION = $pDESCRIPCION;
			$parametro->VALOR 		= $pVALOR;
			$parametro->save();
			$objCom->auditar($request,Auth::user()->id, "created","admin\\params",'{"accion":"ALTA","ID":"' . $pID . '","DESCRIPCION":"' . $pDESCRIPCION. '","VALOR":"' . $pVALOR . '"}');
			
		} else 	{
			$passEncrypt = ParametroController::encrypt_decrypt('encrypt',$pVALOR);
			$passHash = ParametroController::encrypt_decrypt('decrypt',$passEncrypt);
			// dd($passEncrypt, " ---- ", $passHash);

			if($pID=="PWD_CUPONES"){				
					$parametro->where([['ID','=',$pID]])->update(['DESCRIPCION' => $pDESCRIPCION,'VALOR' =>$passEncrypt]);

					ParametroController::setParametro($pID,$passEncrypt);

					$objCom->auditar($request,Auth::user()->id, "updated","admin\\params",'{"accion":"UPDATE","ID":"' . $pID . '","DESCRIPCION":"' . $pDESCRIPCION. '","VALOR":"' . $passEncrypt . '"}');
				}else{
					$parametro->where([['ID','=',$pID]])->update(['DESCRIPCION' => $pDESCRIPCION,'VALOR' => $pVALOR]);

					ParametroController::setParametro($pID,$pVALOR);

					$objCom->auditar($request,Auth::user()->id, "updated","admin\\params",'{"accion":"UPDATE","ID":"' . $pID . '","DESCRIPCION":"' . $pDESCRIPCION. '","VALOR":"' . $pVALOR . '"}');
				}
				
				
				
				}

		return redirect('admin/params');
		
	}	else	{
					return redirect('/logout');
				}
    
});
/*BORRAR UN PARAMETRO*/
Route::post('admin/delparam', function (Request $request) {
	Route::auth();
	if( (Auth::user()) && (Auth::user()->can('settings')) ) {
		$objCom = new comunesController();
		DB::table('GEN_PARAMETROS')->where('ID', '=', $request->ID)->delete();
		$objCom->auditar($request,Auth::user()->id, "deleted","admin\\params",'{"accion":"DELETE","ID":"' . $request->ID . '"}');
		return redirect('admin/params')->with('message', 'Parametro borrado.');
		
	}	else	{
					return redirect('/logout');
				}
});
/*
/*--JROCLAW -> 04/05/21 ->ABM LOCKERS INICIO--*/
/*ABM LOCKERS*/
/*MUESTRA LOS LOCKERS*/

Route::get('admin/existLocker/{id}', 'abmController@existLocker')->name('lockers.exist');

Route::get('admin/abmLockers', 
	['middleware' => ['permission:pedidos'],
	'uses' => 'abmController@selectLockers']
);

/*CREATE/UPDATE LOCKERS*/
Route::post('admin/abmLockers', 
	['middleware' => ['auth'],
	'uses' => 'abmController@create_or_update']
);


/*BORRAR UN LOCKER*/
Route::post('admin/delLocker', function (Request $request) {

	Route::auth();
	if( Auth::user() && Auth::user()->can('settings') ) {
		$objCom = new comunesController();
		
		$qsql = "exec dbo.[ABM_ACCION_LOCKERS] @accion = 'DELETE', @id_locker = " . $request->delete_hidden;

		DB::select($qsql);
		
		$objCom->auditar($request,Auth::user()->id, "deleted","admin\\abmLockers",'{"accion":"DELETE","id_locker":"' . $request->id_locker . '"}');
		return redirect('admin/abmLockers')->with('message', 'Locker borrado.');
		
	}	
	else {
		return redirect('/logout');
	}
});

Route::get('admin/pruebaDatatables', function(){
	return view('datatables/index');
});

/*--JROCLAW -> 04/05/21 ->ABM LOCKERS FIN--*/



/*
SPSDECIDIR servicio_decidir_v2
	Generacion de token de pago decidir 
	Si viene por get lo redireccionamos
*/

Route::get('/spsdecidir/form', function () {
				return redirect('/message-home');	
});
Route::post('mercadopago/notificaciones',['uses' => 'MercadoPagoIPNController@notificacion']); 													// kb-61
Route::get('mercadopago/payment',  ['middleware' => ['permission:pedidos'],'uses' => 'MercadoPagoController@payment']); 						// kb-61
Route::post('mercadopago/status', ['middleware' => ['permission:pedidos'],'uses' => 'MercadoPagoController@paymentCallback']); 					// kb-61
Route::get('mercadopago/status', ['middleware' => ['permission:pedidos'],'uses' => 'MercadoPagoController@paymentCallback']); 					// kb-61
Route::post('mercadopago/form', ['middleware' => ['permission:pedidos'],'uses' => 'MercadoPagoController@paymentFormularioPago']); 				// kb-61
Route::post('mercadopago/form-saldo', ['middleware' => ['permission:pedidos'],'uses' => 'MercadoPagoController@paymentFormularioPagoSaldo']); 	// kb-61
Route::post('spsdecidir/form', ['middleware' => ['permission:pedidos'],'uses' => 'SPSDecidirController@paymentFormularioPagoDecidir']);

Route::get('mercadopago/getPagosRecibidos', 'MercadoPagoController@getPagosRecibidos');
Route::post('mercadopago/webPagosMP', 'MercadoPagoController@webPagosMP');

//Rea
//Route::get('spsdecidir/pago', ['middleware' => ['permission:user_saldo_movimientos'],'uses' => 'SPSDecidirController@paymentFormularioPagoDecidir']); 
Route::post('spsdecidir/pago', ['middleware' => ['permission:pedidos'],'uses' => 'SPSDecidirController@ejecucionDePago']); 
//Route::get('/admin/spsdecidir/prueba', 'SPSDecidirController@servicio_decidir_v2');
Route::post('/admin/spsdecidir', ['middleware' => ['permission:settings'],'uses' => 'SPSDecidirController@guardarParametros']); 
Route::get('/admin/spsdecidir', ['middleware' => ['permission:settings'],'uses' => 'SPSDecidirController@listarParametros']);

/**
 * pago con Saldo
 */
Route::get('/saldo/form', ['middleware' => ['permission:pedidos'],'uses' => 'SaldoController@saldoForm'])->name('saldoform');

Route::get('/saldo_oficio/form', ['middleware' => ['permission:pedidos'],'uses' => 'SaldoController@saldoOficioForm'])->name('saldooficioform');

Route::get('/saldo_telegrama/form', ['middleware' => ['permission:pedidos'],'uses' => 'SaldoController@saldoTelegramaForm']);

/* 
 * Consulta estado de pagos
 */
Route::get('/admin/mercadopago/api-search-payments', ['middleware' => ['permission:listado_pagos_decidir'],'uses' => 'ctrlMercadoPagoApiPaymentsController@searchInsert']);			// kb-148
Route::get('/admin/mercadopago/consulta', ['middleware' => ['permission:listado_pagos_decidir'],'uses' => 'MercadoPagoConsultaController@getListadoPagos']); 						// kb-61
Route::POST('/admin/mercadopago/consulta_result', ['middleware' => ['permission:listado_pagos_decidir'],'uses' => 'MercadoPagoConsultaController@getListadoPagosResultado']); 		// kb-61
Route::POST('/admin/mercadopago/consulta_envios_result', ['middleware' => ['permission:listado_pagos_decidir'],'uses' => 'MercadoPagoConsultaController@getListadoPagosEnvios']); 	// kb-61
Route::get('/admin/spsdecidir/consulta', ['middleware' => ['permission:listado_pagos_decidir'],'uses' => 'SPSDecidirController@getListadoPagos']);
Route::POST('/admin/spsdecidir/consulta_result', ['middleware' => ['permission:listado_pagos_decidir'],'uses' => 'SPSDecidirController@getListadoPagosResultado']);
Route::POST('/admin/spsdecidir/consulta_envios_result', ['middleware' => ['permission:listado_pagos_decidir'],'uses' => 'SPSDecidirController@getListadoPagosEnvios']);
Route::POST('/admin/spsdecidir/consulta_result_export_excel', ['middleware' => ['permission:listado_pagos_decidir'],'uses' => 'ReportePagoExcelController@getListadoPagosResultadoDecidir']); // kb-149
Route::POST('/admin/mercadopago/consulta_result_export_excel', ['middleware' => ['permission:listado_pagos_decidir'],'uses' => 'ReportePagoExcelController@getListadoPagosResultadoMercadoPago']); // kb-149
Route::get('/admin/mercadopago/dif', ['middleware' => ['permission:listado_pagos_decidir'],'uses' => 'ReporteMercadoPagoDifController@getListadoPagos']); // kb-148
Route::POST('/admin/mercadopago/dif/consulta_result', ['middleware' => ['permission:listado_pagos_decidir'],'uses' => 'ReporteMercadoPagoDifController@getListadoPagosResultado']); // kb-148
Route::POST('/admin/mercadopago/dif/consulta_result_export_excel', ['middleware' => ['permission:listado_pagos_decidir'],'uses' => 'ReporteMercadoPagoDifController@getListadoPagosResultado']); // kb-152
/*
 * Consulta Pedidos
 */
 Route::get('/admin/pedidos/consulta', ['middleware' => ['permission:listado_pedidos'],'uses' => 'PedidosController@getListadoPedidos']);
 Route::POST('/admin/pedidos/consulta_result', ['middleware' => ['permission:listado_pedidos'],'uses' => 'PedidosController@getListadoPedidosResultado']);
 Route::POST('/admin/pedidos/consulta_result_export_excel', ['middleware' => ['permission:listado_pedidos'],'uses' => 'ReporteFacturacionExcelController@getListadoCSV']); // kb-151
 Route::get('/admin/pedidos/movimientos', ['middleware' => ['permission:listado_pedidos'],'uses' => 'ReporteMovimientosController@getListado']); 						// kb-154
 Route::POST('/admin/pedidos/movimientos_result', ['middleware' => ['permission:listado_pedidos'],'uses' => 'ReporteMovimientosController@getListadoResultado']);		// kb-154
 Route::POST('/admin/pedidos/movimientos_result_export_excel', ['middleware' => ['permission:listado_pedidos'],'uses' => 'ReporteMovimientosController@exportarXLS']);	// kb-154
/*
 * Cache Flush
 */
/*
 * Consulta Envios
 */
 Route::get('/admin/envios/consulta', ['middleware' => ['permission:listado_pedidos'],'uses' => 'EnviosReporteController@getListadoEnvios']);
 Route::POST('/admin/envios/consulta_result', ['middleware' => ['permission:listado_pedidos'],'uses' => 'EnviosReporteController@getListadoEnviosResultado']);
 Route::POST('/admin/envios/consulta_result_export_excel', ['middleware' => ['permission:listado_pedidos'],'uses' => 'ReporteFacturacionExcelController@getListadoEnvios']); // kb-151
 Route::get('/admin/envios/movimientos', ['middleware' => ['permission:listado_pedidos'],'uses' => 'ReporteMovimientosController@getListado']); 						// kb-154
 Route::POST('/admin/envios/movimientos_result', ['middleware' => ['permission:listado_pedidos'],'uses' => 'ReporteMovimientosController@getListadoResultado']);		// kb-154
 Route::POST('/admin/envios/movimientos_result_export_excel', ['middleware' => ['permission:listado_pedidos'],'uses' => 'ReporteMovimientosController@exportarXLS']);	// kb-154
/*
 * Cache Flush
 */
//Clear Cache facade value:
Route::get('admin/clear-cache', function() {
	//Route::auth();
    //if( (Auth::user()) && (Auth::user()->can('settings')) ) {
		$exitCode = Artisan::call('cache:clear');
		
		 $path = base_path('bootstrap/cache');
				
		if(is_file( $path . '/config.php')){
		//	echo 'config - Eliminar';
			unlink( $path . '/config.php' );
		}
		
		if(is_file( $path . '/services.php')){
		//	echo 'services - Eliminar' ;
			unlink( $path . '/services.php' );
		}
		
		$cookie = 'correo_session_'. env('APP_ENV', 'local');
		
		\Cookie::forget($cookie); 
		
		return '<h1>Cache facade value cleared</h1>';
		
		
	//} else {
	//	return '<h1>Error</h1>';
	//}
});

//Reoptimized class loader:
Route::get('admin/optimize', function() {
	Route::auth();
	if( (Auth::user()) && (Auth::user()->can('settings')) ) {
		$exitCode = Artisan::call('optimize');
		return '<h1>Reoptimized class loader</h1>';
	} else {
		return '<h1>Error</h1>';
	}
});
//Clear View cache:
Route::get('admin/view-clear', function() {
	Route::auth();
	if( (Auth::user()) && (Auth::user()->can('settings')) ) {
		$exitCode = Artisan::call('view:clear');
		return '<h1>View cache cleared</h1>';
	} else {
		return '<h1>Error</h1>';
	}
});
//Clear Config cache:
Route::get('admin/config-cache', function() {
	Route::auth();
	if( (Auth::user()) && (Auth::user()->can('settings')) ) {
		/* $exitCode = Artisan::call('config:cache'); comment kb-132 */
		return '<h1>NO FUNCIONA Clear Config cleared</h1>'; /* kb-132 add text NO FUNCIONA */
	} else {
		return '<h1>Error</h1>';
	}
});
/*
 * Show checkout 
 */
Route::get('/getToken', function () {
       Route::auth();
	   if(Auth::user()){
		  echo Session::get('ws-token');
	   }else{
		   return redirect('/'); 
	   }
});


/*
Route::get('admin/user', function() {
	if( (Auth::user()) && (Auth::user()->can('edit_user')) ) {
		$objCom = new comunesController();
		$usuario = $objCom->devolverPadreWS();
		$param = array("size"=>"LARGE");
	
		$objPickUP = new PickUPController();
		$diasPickUP = $objPickUP->diasPickup();
		$franjaHorariaPickUP = $objPickUP->franjasHorariasPickup();
		
		$sucursalesController = new SucursalesController;
		$provincias = $sucursalesController->provincias();
		
		return view('user', [ 'name' => Auth::user()->name, 
							  'lastname' => Auth::user()->lastname, 
							  'email' => Auth::user()->email, 
							  'id' => Auth::id(),
							  'diasPickUP' => $diasPickUP->datosPickup,
							  'franjaHorariaPickUP' => $franjaHorariaPickUP->datosPickup,
							  'provincias' => $provincias,
							  'usuario' => $usuario,
							  'modals' => $objCom->getModals("0",$param)]);
	}else{
		return View::make('errors.404');
	}
});
*/

/*
 * Pickup
 */
Route::get('admin/user', ['middleware' => ['permission:edit_user'], 'uses' => 'UserController@datosUsuario']);

// Route::get('admin/user03_azt469', ['middleware' => ['permission:edit_user'], 'uses' => 'UserController@datosUsuario03']);
Route::get('admin/user03_azt469', function () { return redirect('message-home');});

Route::get('admin/user/{cupon}', ['middleware' => ['permission:edit_user'], 'uses' => 'UserController@datosUsuario']);

Route::post('datos-domicilio',['middleware' => ['permission:edit_user'], 'uses' => 'DomicilioRemitenteController@postDomicilio']);
Route::get('traer-domicilio', ['middleware' => ['permission:edit_user'], 'uses' => 'DomicilioRemitenteController@traerDomicilio']);
Route::get('baja-domicilio', ['middleware' => ['permission:edit_user'], 'uses' => 'DomicilioRemitenteController@bajaDomicilio']);

Route::post('datos-colecta', ['middleware' => ['permission:edit_user'], 'uses' => 'PickUPController@postPickup']);
Route::get('traer-colecta', ['middleware' => ['permission:edit_user'], 'uses' => 'PickUPController@traerPickUp']);
Route::get('novedades-colecta', ['middleware' => ['permission:edit_user'], 'uses' => 'PickUPController@novedadesPickup']);

Route::post('datos-pickup', ['middleware' => ['permission:edit_user'], 'uses' => 'PickUPController@postPickup']);
Route::get('traer-pickup', ['middleware' => ['permission:edit_user'], 'uses' => 'PickUPController@traerPickUp']);

Route::get('novedades-pickup', ['middleware' => ['permission:edit_user'], 'uses' => 'PickUPController@novedadesPickup']);

Route::get('dias-pickup', 	  ['middleware' => ['permission:edit_user'], 'uses' => 'PickUPController@diasPickup']);
Route::get('horarios-pickup', ['middleware' => ['permission:edit_user'], 'uses' => 'PickUPController@franjasHorariasPickup']);

Route::post('/cancelar_pickup', 'EnviosController@cancelarPickup');

// Route::post('/cancelar_pickup', function(){
// 	return true;
// });



Route::get('admin/user/{id}', function ( $id ) {
       return  'OK';
});
Route::post('admin/user/credentials', ['middleware' => ['permission:edit_user'], 'uses' => 'UserController@postCredentials']);

Route::post('admin/user/datos', ['middleware' => ['permission:edit_user'], 'uses' => 'UserController@postDatosUsuario']);

/*Datos adicionales de facturacion de alta de cliente*/
Route::get('datosadic', ['middleware' => ['permission:datosadicionales'], 'uses' => 'datosAdicController@form'])->name('FORM');
//Route::get('datosadicreq', ['middleware' => ['permission:datosadicionales'], 'uses' => 'datosAdicController@form'])->name('ENVIOREDIRECT'); //SIEMPRE TENDRIA QUE IR A LA HOME PARA SELECCIONAR CONSUMIDOR FINAL O EMPRESA
Route::get('datosadicreqmasivo', ['middleware' => ['permission:datosadicionales'], 'uses' => 'datosAdicController@form'])->name('MASIVO');
Route::post('datosadicSet', ['middleware' => ['permission:datosadicionales'], 'uses' => 'datosAdicController@set']);
Route::post('actualizainfocliente', ['middleware' => ['permission:datosadicionales'], 'uses' => 'datosAdicController@actualizarDatosCliente']);
Route::post('actualizaSucursalCabecera', ['middleware' => ['permission:datosadicionales'], 'uses' => 'datosAdicController@modificarSucursalCabecera']);
/*
 * Configuraciones
 */
Route::get('/admin/configuraciones', function () {
	    Route::auth();
		if( (Auth::user()) && (Auth::user()->can('settings')) ) {
			return view('configuraciones');
		}else{
			return redirect('/logout');
		}			
});
/*Version*/
Route::get('/admin/version', function () {
	    Route::auth();			
		if( (Auth::user()) && (Auth::user()->can('settings')) ) {
			return view('version');
		}else{
			return redirect('/logout');
		}			
}); 
/* TMP */
/*Repositorio */
Route::get('repositorio', 'EnviosRepositorioController@getEnviosRepositorio'); 


// Captura de error y pagina personalizada
// v 1.0.5
Route::get('error', function() {	
	return View::make('errors.500');
});
// Route::get('enreparacion', function() {	
// 	return View::make('mcr.en_reparacion');
// });
//Control de codigo postal
Route::post('/checkcp', function (Request $request) {
	$sucursalesController = new SucursalesController;
	$sucursalesController->validaCPyProvincia($request);
});

//jroclaw->12/11->Impresion Rotulo
Route::get('regisadic', 'regisAdicController@form')->name('FORM');

Route::get('/sucursales2/{prov_id}/{loc_id}/{tipo}/', function ( $prov_id , $loc_id, $tipo) {
       return  SucursalesController::sucursales2($prov_id, $loc_id, $tipo);
});
Route::get('/eliminar/{titulo}', function ($titulo) {
       $link = "../pdffiles/".$titulo.".pdf";
		if(file_exists($link)){
			unlink($link);
			return 'Eliminado';
		}

});
Route::post('genrotulo', function(Request $request){
	$rotuloController = new regisAdicController;
	return $rotuloController->crearRotulo($request);
});

Route::post('genrotuloIntern', function(Request $request){
	$internacionalController = new InternacionalesController();
	return $internacionalController->crearRotuloIntern($request);
});

Route::post('checkcprotulo', function (Request $request) {
	$rotuloController = new regisAdicController;
	$rotuloController->validarCP($request);
});

Route::get('envioCuponesAutomatico', 'EnviosController@llama_reenviar_grilla');

//Route::get('cron_reenvio_novedades','EnviosController@reclama_tn');


/*Pdf para rotulo masivo - prueba*/

Route::get('/rotulomasivo', function () {

    return view('rotMasivoPdfs',[
        'parametro'=>'prueba'
    ]);
});

Route::post('generarRotulos', 'RotuloController@generarRotulos');

Route::get('getPdf','RotuloController@getPdf')->name('getPdf');

Route::post('acepta_encuesta', 'MessageHomeController@acepta_encuesta')->name('acepta_encuesta');

Route::get('getRespuestaLocker','LockerPudoPruebaController@getRespuestaLocker')->name('getRespuestaLocker');

Route::get('cron',function(){
	return CronController::procesar_pedidos_MP();
});




/*ABM POPUPS*/
/*MUESTRA LOS POPUPS*/
Route::get('admin/popups', function () {		
	Route::auth();
	$objCom = new comunesController();
	$popupController = new PopupsController();
		
	if( Auth::user() && Auth::user()->can('settings') ) {     
		$popups = $popupController->getPopups();
		return view('configuraciones.popups', 
			[ 
				'items' => $popups,
				'modals' => $objCom->getModals("0")
			]);
	}else{
		return redirect('/logout');
	}	
});
/*ALTA/UPDATE POPUPS*/
Route::post('admin/popups', function (Request $request) {
	Route::auth();
    /*$validator = Validator::make($request->all(), [
        'ID' => 'required|max:50',
		'DESCRIPCION' => 'required|max:255',
		'VALOR' => 'required|max:512',
    ]);
	
    if ($validator->fails()) {
        return redirect('admin/params')
            ->withInput()
            ->withErrors($validator);
    }
	*/

	if( (Auth::user()) && (Auth::user()->can('settings')) ) {
		
		$popupController = new PopupsController();

	
		$datos_popup = $popupController->getPopups($request->ID);
	
		$objCom = new comunesController();
		$pID 			= $objCom->treatStr($request->ID);
		$pFec_Inicio 	= $objCom->treatStr($request->Fec_Inicio);
		$pFec_Fin 	= $objCom->treatStr($request->Fec_Fin);
		$pTitulo 	= $objCom->treatStr($request->Titulo);
		$pCuerpo 	= $objCom->treatStr($request->Cuerpo);
		$pHabilitado 	= $objCom->treatStr($request->Habilitado);
		$pMandatorio 	= $objCom->treatStr($request->Mandatorio);
		
	

		if (COUNT($datos_popup) == 0){
			
			$mensaje = $popupController->insertPopup($pID,$pFec_Inicio,$pFec_Fin,$pTitulo,$pCuerpo,$pHabilitado,$pMandatorio);
		
			
			//$objCom->auditar($request,Auth::user()->id, "created","admin\\params",'{"accion":"ALTA","ID":"' . $pID . '","DESCRIPCION":"' . $pDESCRIPCION. '","VALOR":"' . $pVALOR . '"}');
			
		} else 	{
				
					$mensaje = $popupController->updatePopup($pID,$pFec_Inicio,$pFec_Fin,$pTitulo,$pCuerpo,$pHabilitado,$pMandatorio);

					//$popup->where([['ID','=',$pID]])->update(['Fec_Inicio' => $pFec_Inicio,'Fec_Fin' => $pFec_Fin,'Titulo' => $pTitulo,'Cuerpo' => $pCuerpo,
					//										  'Habilitado' => $pHabilitado,'Mandatorio' => $pMandatorio]);
					
					//ParametroController::setParametro($pID,$pVALOR);
					
					//$objCom->auditar($request,Auth::user()->id, "updated","admin\\params",'{"accion":"UPDATE","ID":"' . $pID . '","DESCRIPCION":"' . $pDESCRIPCION. '","VALOR":"' . $pVALOR . '"}');
				

				}

	
		if ($mensaje == 'ok'){
			return redirect('admin/popups');			
		}
		else {
			return redirect('admin/popups')->with('message', $mensaje);;			
		}		

		
		
	}	else	{
					return redirect('/logout');
				}
    
});
/*BORRAR UN POPUP*/
Route::post('admin/delpopup', function (Request $request) {
Route::auth();
if( (Auth::user()) && (Auth::user()->can('settings')) ) {

	$popupController = new PopupsController();
	
	$popupController->delPopup($request->ID);

	//DB::table('POPUP')->where('ID', '=', $request->ID)->delete();
	
	return redirect('admin/popups')->with('message', 'Popup borrado.');
	
}	else	{
				return redirect('/logout');
			}
});


Route::get('cuponesWCP','CuponesWCPController@getRespuestaCupones')->name('getRespuestaCupones');


//CPA
Route::get('/cpa_normalizacion', ['middleware' => ['permission:envios'],'uses' => 'CPAController@index']);
Route::post('/cpa_normalizacion', ['middleware' => ['permission:envios'],'uses' =>  'CPAController@guardaEnvio']);


Route::post('/addCupon', 'UserController@addCupon');
Route::get('/getCupones', 'UserController@getCupones');
	/*Servicios +*/
Route::get('/subirarchivos', ['middleware' => ['permission:settings'], function () { 
	if(Auth::user()){
    		return view('subirarchivo');
	}else{
		return redirect('/logout');
	}
}]);
Route::post('/subir_archivo', ['middleware' => ['permission:envios'],'uses' => 'SubirArchivosController@subirArchivos']);


Route::get('get_status_mp/{external_reference}', function ($external_reference) { 
	$mp = new MercadoPagoController();

	$payment = $mp->getPagosRecibidos($external_reference);
	$array_payment = (array)$payment;
	dd($array_payment);
});

Route::get('emarsys', function(){
	return view('emarsys');
})->name('emarsysView');


Route::get('/vista_pickup/{offset}', function ($offset) {
	return  EnviosController::vistaPickup( $offset);
});


//CREO RUTA PARA PROBAR API
// Route::post('/emarsys_api', function(Request $request){	

// 	$nombre = $request->nombre;
// 	$apellido = $request->apellido;
// 	$email = $request->email;
	
// 	$datos = new SuiteApiController();
// 	$datos->envioDatos($nombre,$apellido,$email);	

// 	return view('emarsys', ['respuesta'=>'Registro insertado!']);
// })->name('emarsysDatos');

function registerDatos()
{
	$sucursalesController = new SucursalesController;

    $provincias = $sucursalesController->provincias();

    $tipoDocumentos = RegisterController::getDocs();

    $rubros = RegisterController::getRubros();

    $datos_param = DB::table('GEN_PARAMETROS')->where('ID', '=', 'precio_oficio')->get();

	return [

        'valorOficio'=>$datos_param[0]->VALOR,

        'provincias' => $provincias,

        'tipoDocumentos' => $tipoDocumentos,

        'rubros' => $rubros

		   ];
}



//RUTAS INTEGRACIONES
Route::get('primeros-pasos', function(){
	return view('integraciones.integraciones',registerDatos());
})->name('primeros-pasos');

Route::get('mi-correo', function(){
	return view('integraciones.integraciones',registerDatos());
})->name('mi-correo');

Route::get('paq-ar', function(){
	return view('integraciones.integraciones',registerDatos());
})->name('paq-ar');

Route::get('preguntas-frecuentes', function(){
	return view('integraciones.integraciones',registerDatos());
})->name('preguntas-frecuentes');

Route::get('contact', function(){
	return view('integraciones.integraciones',registerDatos());
})->name('contact');

Route::post('contactoIntegraciones', 'contactController@contactoIntegraciones');

// Route::get('test_analytics', function(){
// 	return view('test_analytics');
// });

// Route::get('get_status_mp_id/{payment_id}', function ($payment_id) { 
// 	$mp = new MercadoPagoController();

// 	$payment = $mp->getPagosRecibidosPorPaymentID($payment_id);
// 	$array_payment = (array)$payment;
// 	dd($array_payment);
// });

//--  Rutas para pruebas
Route::group(['prefix' => 'mcr'], function () {
	Route::get('nuevos_envios', function () {
		return view('mcr/nuevos_envios');
	});

    Route::get('register', function () {
        return view('mcr/register');
    });
});

// Register new routes
Route::post('/getDataAfip', 'Auth\RegisterController@getDataAfip');
Route::post('registerStepOne', 'Auth\RegisterController@registerStepOne')->name('registerStepOne');
Route::post('registerStepTwo', 'Auth\RegisterController@registerStepTwo')->name('registerStepTwo');
Route::post('registerReSendEmail', 'Auth\RegisterController@registerReSendEmail')->name('registerReSendEmail');

Route::get('/serviciosPostalesListado', ['middleware' => ['permission:envios'], 'uses' => 'EnviosController@cargaListadoSIE'])->name('serviciosPostalesListado');
Route::get('/serviciosPostalesPagados', ['middleware' => ['permission:envios'], 'uses' => 'EnviosController@cargaPagadosSIE'])->name('serviciosPostalesPagados');
Route::post('/cancelarServicioPostal', ['middleware' => ['permission:envios'], 'uses' => 'PedidosController@eliminarEnvioSIE'])->name('cancelarServicioPostal');

// Mis envios new routes
Route::get('/mis-envios', ['middleware' => ['permission:envios'], 'uses' => 'MisEnviosController@cargaEnvio'])->name('mis-envios');
Route::get('/mis-envios-duplicar', ['middleware' => ['permission:envios'],'uses' => 'MisEnviosController@duplicarEnvio']);
Route::post('/misEnviosConsultaActivado', ['middleware' => ['permission:envios'],'uses' => 'MisEnviosController@verificarActivacion']);
Route::get('/misEnviosCheckout',  ['middleware' => ['permission:pedidos'], 'uses' => 'MisEnviosController@checkout']);
Route::post('/misEnviosCheckout',  ['middleware' => ['permission:pedidos'], 'uses' => 'MisEnviosController@checkout']);

Route::post('/mod-envio', ['middleware' => ['permission:envios'], 'uses' => 'MisEnviosController@showModEnvio']);
Route::post('/mod-envio-fulFillment', ['middleware' => ['permission:envios'], 'uses' => 'MisEnviosController@showModEnvioFulFillment']);

//emarsys
Route::get('/envioemarsys', 'EnvioEmarsysController@cargaArchivo');

//Volver del review al checkout
Route::post('review/misEnviosCheckout',  ['middleware' => ['permission:pedidos'], 'uses' => 'MisEnviosController@reviewToCheckout']);
//Route::get('review/misEnviosCheckout',  ['middleware' => ['permission:pedidos'], 'uses' => 'MisEnviosController@reviewToCheckout']);
Route::post('review/misEnviosCheckoutCla',  ['middleware' => ['permission:pedidos'], 'uses' => 'MisEnviosController@reviewToCheckoutCla']);

Route::post('mis-envios-post', 'MisEnviosController@cargaEnvioPost');

// Envios Masivos envios new routes
Route::get('/enviosMasivos', ['middleware' => ['permission:importarenvios'],'uses' => 'EnviosMasivosController@cargaEnvioMasivo']);
Route::post('/validaFile', ['middleware' => ['permission:importarenvios'], 'uses' => 'EnviosMasivosController@validaExcelFile']);
Route::post('/processFile', ['middleware' => ['permission:importarenvios'], 'uses' => 'EnviosMasivosController@processExcelFile'] );
Route::post('/enviosMasivosPost', 'MisEnviosController@cargaEnvioMasivoPost');
Route::post('/misEnviosMasivosCheckout',  ['middleware' => ['permission:pedidos'], 'uses' => 'MisEnviosController@checkoutMasivo']);

Route::get('impersonate/{id}', 'ImpersonateController@index');

Route::get('admin/promociones', 'PromocionesController@index')->name('promociones.index');
Route::post('admin/promociones', 'PromocionesController@store')->name('promociones.store');
Route::delete('admin/promociones/{id}', 'PromocionesController@destroy')->name('promociones.destroy');

// fulfillment
Route::get('fulfillment', function () {
	return view('fulfillment.alta_sku');
});
Route::get('/fulfillment/sku-alta/{pagina?}', ['middleware' => ['permission:envios'],'uses' => 'FulfillmentController@cargaSKU']);
Route::post('/fulfillment/sku-alta', ['middleware' => ['permission:envios'],'uses' => 'FulfillmentController@altaSKU']);
Route::post('/fulfillment/sku-editar/{sku}', ['middleware' => ['permission:envios'],'uses' => 'FulfillmentController@editarSKU']);
Route::post('/fulfillment/sku-baja/{sku}', ['middleware' => ['permission:envios'],'uses' => 'FulfillmentController@bajaSKU']);
Route::get('/fulfillment/terminos-y-condiciones', ['middleware' => ['permission:envios'],'uses' => 'FulfillmentController@terminosYCondiciones']);
Route::post('/fulfillment/actualizar-activador', ['middleware' => ['permission:envios'],'uses' => 'FulfillmentController@actualizaActivador']);
Route::get('/fulfillment/consulta-stock/{pagina?}', ['middleware' => ['permission:envios'],'uses' => 'FulfillmentController@consultaMaterial'])->name('consultaMaterial');
Route::get('/fulfillment/nuevo-envio/{pagina?}', ['middleware' => ['permission:envios'],'uses' => 'FulfillmentController@nuevoEnvio'])->name('nuevoEnvioFulfillment');
Route::post('/fulfillment/nuevo-envio/{pagina?}', ['middleware' => ['permission:envios'],'uses' => 'FulfillmentController@nuevoEnvio'])->name('nuevoEnvioFulfillmentPaginado');
Route::get('/fulfillment/nuevo-envio-tabla', ['middleware' => ['permission:envios'],'uses' => 'FulfillmentController@cargarTablaNuevoEnvio'])->name('nuevoEnvioFulfillmentTabla');
Route::get('/fulfillment/nuevo-envio/pagina', ['middleware' => ['permission:envios'],'uses' => 'FulfillmentController@cargarTablaNuevoEnvio'])->name('nuevoEnvioFulfillmenttest');
Route::get('/fulfillment/mis-pedidos', ['middleware' => ['permission:envios'],'uses' => 'FulfillmentController@getPedidos'])->name('getPedidos');
Route::post('/fulfillment/guardarPedido', ['middleware' => ['permission:envios'],'uses' => 'FulfillmentController@guardaEnvio'])->name('guerdarPedidosFulFillment');
// Route::get('/fulfillment/turnos', ['middleware' => ['permission:envios'],'uses' => 'FulfillmentController@getTurnos'])->name('getTurnos');
Route::get('/fulfillment/turnos/{pagina?}', ['middleware' => ['permission:envios'],'uses' => 'FulfillmentController@getTablaTurnos'])->name('getTablaTurnos');
Route::get('/fulfillment/turnos-retiro/{pagina?}', ['middleware' => ['permission:envios'],'uses' => 'FulfillmentController@getTablaTurnosRetiro'])->name('getTablaTurnosRetiro');
Route::get('/fulfillment/turnos-ocupados', ['middleware' => ['permission:envios'],'uses' => 'FulfillmentController@obtenerTurnosOcupados'])->name('obtenerTurnosOcupados');
Route::get('/fulfillment/productos-turno/{id}', ['middleware' => ['permission:envios'],'uses' => 'FulfillmentController@obtenerProductosPorTurno'])->name('obtenerProductosPorTurno');
Route::post('/fulfillment/guardar-turno', ['middleware' => ['permission:envios'],'uses' => 'FulfillmentController@guardarTurno'])->name('guardarTurno');
Route::delete('/fulfillment/cancelar-turno/{turnoId}', ['middleware' => ['permission:envios'],'uses' => 'FulfillmentController@cancelarTurno'])->name('cancelarTurno');
Route::put('/fulfillment/editar-turno', ['middleware' => ['permission:envios'],'uses' => 'FulfillmentController@editarTurno'])->name('editarTurno');
Route::put('/fulfillment/editar-turno-retiro', ['middleware' => ['permission:envios'],'uses' => 'FulfillmentController@editarTurnoRetiro'])->name('editarTurnoRetiro');
Route::post('/fulfillment/guardarPedidoColecta', ['middleware' => ['permission:envios'],'uses' => 'FulfillmentController@guardaEnvioTurnoColecta'])->name('guardaEnvioTurnoColecta');
Route::post('/fulfillment/guardaEnvioTurnoRetiro', ['middleware' => ['permission:envios'],'uses' => 'FulfillmentController@guardaEnvioTurnoRetiro'])->name('guardaEnvioTurnoRetiro');
Route::get('/fulfillment/validar-domicilio-colecta', ['middleware' => ['permission:envios'],'uses' => 'FulfillmentController@validarDomicilioColecta'])->name('validarDomicilioColecta');
Route::post('/fulfillment/agregar-bolsa', ['middleware' => ['permission:envios'],'uses' => 'FulfillmentController@agregarProductoBolsa']);
Route::post('/fulfillment/material-armado', ['middleware' => ['permission:envios'],'uses' => 'FulfillmentController@getMaterialArmadoFulfillment']);
Route::post('actualiza-activador', ['middleware' => ['permission:edit_user'], 'uses' => 'FulfillmentController@actualizaActivador']);
Route::post('/fulfillment/datos-contacto', ['middleware' => ['permission:envios'],'uses' => 'FulfillmentController@obtenerDatosContacto']);

Route::get('/fulfillment/test-volumen', function () {
	return view('fulfillment.test_volumen');
})->middleware(['permission:envios']);

// Fulfillment Envios Masivos
Route::get('/fulfillment/enviosMasivos', ['middleware' => ['permission:importarenvios'],'uses' => 'FulfillmentEnviosMasivosController@cargaEnvioMasivoFulfillment']);
Route::post('/fulfillment/validaFile', ['middleware' => ['permission:importarenvios'], 'uses' => 'FulfillmentEnviosMasivosController@validaExcelFile']);
Route::post('/fulfillment/processFile', ['middleware' => ['permission:importarenvios'], 'uses' => 'FulfillmentEnviosMasivosController@processExcelFile'] );
Route::post('/fulfillment/enviosMasivosFulfillmentPost', 'MisEnviosController@cargaEnvioMasivoFulfillmentPost');
Route::post('/fulfillment/misEnviosMasivosFulfillmentCheckout',  ['middleware' => ['permission:pedidos'], 'uses' => 'MisEnviosController@checkoutMasivoFulfillment']);

Route::post('/checkSesion', function () {
	Route::auth();
	if( (Auth::user())) {
		return 1;
	}else{
		return false;
	}			
});

//--  SELLO DIGITAL JONATAN
Route::get('sello_digital',  ['middleware' => ['permission:rotulo'], 'uses' => 'SelloDigitalController@index']);
// Route::get('sello_digital',  function(){
// 	$sello = new App\Http\Controllers\SelloDigitalController;
// 	$sello->getRotulo();
// });
Route::post('sello_digital', ['middleware' => ['permission:rotulo'], 'uses' => 'SelloDigitalController@getSello'])->name('sello_digital.getSello');

Route::post('generarSellos', 'SelloDigitalController@generarSellos');

Route::get('getPdfSello','SelloDigitalController@getPdfSello')->name('getPdfSello');

Route::get('goToPaqar', 'MessageHomeController@goToPaqar');

Route::get('remoteLoginSIE', 'PedidosController@remoteLoginSIE');


Route::post('eventos', 'InicioController@eventos')->name('eventos');

Route::get('remote_login', 'RemoteLoginController@login');

Route::get('cronRecupero/{ids}',  ['middleware' => ['role:admin'],'uses' => 'ImpersonateController@RecuperadorCron']);

Route::get('test_remote_login', 'RemoteLoginController@test');

Route::post('webhook', function(){
	return 'ok';
});

Route::get('reserva', function(){
	$FF = new FulfillmentController();
	$objCom = new comunesController();
	$usuarioPadre = $objCom->devolverDomicilioPadre();

	$response = $FF->procesarSolicitud2('R',$usuarioPadre["nrocliente"], 'Block02', 1);
	dd($response);
});

//test
// Route::get('/pdf/cn22/demo', 'Cn22Controller@demo');
Route::get('/pdf/cn23/demo', 'Cn23Controller@demo');
Route::get('/pdf/cp71/demo', 'Cn23Controller@generatecp71');
Route::get('/pdf/declcont/demo', 'Cn23Controller@DeclConte');
// Route::get('/pdf/rem/demo', 'REMController@demo');
Route::get('/pdf/cn22/demo', 'Cn22Controller@demo');
// Route::post('/pdf/cn23/demo', 'Cn22Controller@demo');

//
// Route::get('/pdf/cn22/generate', 'Cn22Controller@generate');
// Route::get('/pdf/cn23/generate', 'Cn23Controller@generate');
// Route::get('/pdf/rem/generate', 'REMController@demo')->name('rem.generate');
// Route::post('/pdf/rem/generate', 'REMController@generate');
// Route::post('/pdf/cn22/generate', 'Cn22Controller@generate');
// Route::post('/pdf/cn23/generate', 'Cn23Controller@generate');

Route::get('solicitud-de-baja', function () {
    if (Auth::user()) {
        $objCom = new comunesController();
        $usuario = $objCom->devolverPadreWS();

        // si el usuario no es padre, lo sacamos
        if (!$usuario->extradata->esPadre) {
            return redirect('/')->with('error', 'Solo el usuario principal puede solicitar la baja.');
        }

        $nombre = $usuario->extradata->razonSocial;
        $email = $usuario->extradata->email;
        $nroCliente = $usuario->extradata->nroCliente;
        $esreadonly = " disabled ";

        return view('baja.solicitud_de_baja', [
            'esreadonly' => $esreadonly,
            'nombre' => $nombre,
            'email' => $email,
            'nroCliente' => $nroCliente
        ]);
    } else {
        return redirect('/logout');
    }
})->name('solicitud-de-baja');

