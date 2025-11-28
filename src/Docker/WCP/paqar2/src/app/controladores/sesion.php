<?php

/**
 * Clase controlador de sesion
 * @parametros 30708
 * @parametros 273577
 * @author N/A
 * @version 1.0.4
 * @modifications
 * 04/05/2016 - GCar - 1.0.1 - Cuando alcanza el maximo de sesiones se cambia el mensaje por: Existe un usuario ya logueado...
 * 04/05/2016 - GCar - 1.0.2 - Damos prioridad al parametro $_SESSION['mot'] como el CLI_FAP
 * 15/06/2017 - GCar - 1.0.3 - Se cambia getSucursales por getSucursalesAsigna
 * 11/04/2018 - GCar - 1.0.4 - Se redirecciona siempre al index, no se selecciona un cliente ya que paqar lo hace en la imposicion.
 *							   Queda deprecada la seleccion de cliente.
 * 
 */
require_once($_SESSION['RUTA_SITIO'] . '/lib/classes/controlador.class.php');
require_once($_SESSION['RUTA_SITIO'] . '/app/modelos/modeloSesion.php');
require_once($_SESSION['RUTA_SITIO'] . '/app/vistas/sesion/index.php');
require_once($_SESSION['RUTA_SITIO'] . '/app/vistas/sesion/login.php');
require_once "lib/classes/ldapAuthentication.class.php";
require_once "lib/classes/dbAuthentication.class.php";
require_once($_SESSION['RUTA_SITIO'] . '/app/modelos/modeloParametros.php');
require_once($_SESSION['RUTA_SITIO'] . '/app/modelos/modeloParametroPerfil.php');

class sesion extends Controlador
{
    public $error = null;
    public $acredit = null;
    public $titulo = null;
    public $usuario = array();
    public $perfiles = array();
    //VERSION DE PHP, CADA VEZ QUE SE ENVIA UN CAMBIO AL WEBMASTER SE TIENE QUE INCREMENTAR
    //public $app_PHP_VERSION = "3"; 
    public $app_PHP_VERSION = "4"; //-- modificado: 25-06-2026 - CA
    public function sesion()
    {
        $this->modelo = new ModeloSesion();
        $this->acredit = new Acredit();
        $this->controladorDefault = "sesion";
        $this->accionDefault = "index";
    }
    var $errorAnterior = NULL;
    // Navegadores
    const NAV_IE = "ie";
    const NAV_FIREFOX = "firefox";
    const NAV_OTRO = "otro";
    //VERIFICAMOS SI EL USUARIO ES UN ADMINISTRADOR Y SI ESTA ACCEDIENDO DESDE INTERNET PARA BLOQUEAR SU ACCESO
    public function esAdminyEstaenInternet($usuario = "")
    {
        if (($usuario == "") || (!isset($usuario)))
            $usuario = $_SESSION["ck_usrUsername"];

        //CHEQUEAMOS SI EL LOGIN DEL USERNAME ES UN USUARIO SETEADO COMO ADMIN
        $esadmin = false;
        $estaeninternet = false;

        include_once($_SESSION['RUTA_SITIO'] . '/lib/classes/blowfish.class.php');
        $aux = new blowfish();
        $archivo = 'lib/includes/datos.xml';
        if (file_exists($archivo)) {
            $datos = simplexml_load_file($archivo);
            $intranet_domain = (isset($datos->intranet_domain)) ? pack("H*", $datos->intranet_domain) : "";
            $intranet_server = (isset($datos->intranet_server)) ? pack("H*", $datos->intranet_server) : "";
            $admin_user_1 = (isset($datos->admin_user_1)) ? pack("H*", $datos->admin_user_1) : "";
            $admin_user_2 = (isset($datos->admin_user_2)) ? pack("H*", $datos->admin_user_2) : "";
            if ($intranet_domain != "") $intranet_domain = $aux->decrypt($intranet_domain);
            if ($intranet_server != "") $intranet_server = $aux->decrypt($intranet_server);
            if ($admin_user_1 != "") $admin_user_1 = $aux->decrypt($admin_user_1);
            if ($admin_user_2 != "") $admin_user_2 = $aux->decrypt($admin_user_2);
        }
        $esadmin1 = strpos(strtoupper($usuario), strtoupper($admin_user_1));
        $esadmin2 = strpos(strtoupper($usuario), strtoupper($admin_user_2));
        if (($esadmin1 !== false) || ($esadmin2 !== false))
            $esadmin = true;

        //verificamos que se encuentre el dominio correoargentino en el mail
        $nombre_servidor = $_SERVER["SERVER_NAME"];
        $ip_servidor = $_SERVER["SERVER_ADDR"];

        $esintranet1 = strpos($nombre_servidor, $intranet_domain);
        $esintranet2 = strpos($ip_servidor, $intranet_server);

        //SI TODOS SON FALSOS, NO ESTA EN LA INTRANET
        if (($esintranet1 === false) && ($esintranet2 === false)) {
            $estaeninternet = true;
        }
        $adminyeninternet = false;
        if (($esadmin == true) && ($estaeninternet == true))
            $adminyeninternet = true;

        $ret = new stdClass();
        $ret->esadmin = $esadmin;
        $ret->estaeninternet = $estaeninternet;
        $ret->adminyeninternet = $adminyeninternet;

        return $ret;
    }
    public function index($vista = null)
    {
        $modeloParam = new ModeloParametros();
        $tipomenu = $modeloParam->getParametro("MENU_EN_TODAS");
        if ($this->esMobile() === true)
            $tipomenu = 99;
        switch ($tipomenu) {
            case 0:
                #$_LAYOUT = 'default2';
                $_LAYOUT = 'index2';
                break;
            case 1:
                $_LAYOUT = 'default2';
                break;
            case 2:
                $_LAYOUT = 'default3';
                break;
            case 99:
                $_LAYOUT = 'default_mobile'; //menú horizontal en todas las páginas
                break;
        }
        /*
		ES NECESARIO TENER:
		* UNA SUCURSAL RELACIONADA AL USUARIO
			*	EN EL CASO DE NO TENERLO EMITIMOS UN MENSAJE INFORMANDO QUE DEBE RELACIONAR UNA SUCURSAL AL USUARIO
		* UN CLIENTE ASOCIADO EN SESION, 
			*	EN EL CASO DE NO TENERLO:
				REDIRECCIONAMOS A LA PANTALLA PARA SELECCION DE CLIENTE Y LO CARGAMOS EN SESION.
		*/
        if ((isset($_SESSION["ck_sucursal"])) && ($_SESSION["ck_sucursal"] != "")) {
            $this->setLayout($_SESSION['RUTA_SITIO'] . "/lib/includes/layout/" . $_LAYOUT . ".php");
            $this->myVista = new index($this);

            /*
			//1.0.4
			//DEPRECADO 
			//SI TENEMOS ASOCIADO A UN CLIENTE VAMOS AL INDEX POR DEFECTO
			if ( (isset($_SESSION["CLI_FAP"])) && ($_SESSION["CLI_FAP"] != "") ){
				$this->setLayout($_SESSION['RUTA_SITIO'] . "/lib/includes/layout/" . $_LAYOUT . ".php");
				$this->myVista = new index($this);
			} else 	{
						//SI NO ESTA UN CLIENTE ASOCIADIO EN SESION SELECCIONAMOS AL MENOS UNO
						require_once($_SESSION['RUTA_SITIO'] . '/app/modelos/modeloCliente.php');
						$modeloCliente = new modeloCliente();
						$hash = array("pVIGENTES"=>"1");
						$clientes = $modeloCliente->getClientes($hash);
						//SI SOLO HAY UN CLIENTE LO PRE CARGAMOS EN SESION
						if (COUNT($clientes) == 1){
							$_SESSION["CLI_RUTA_LOGO"] = $clientes[0]["CLI_RUTA_LOGO"];
							$_SESSION["CLI_CODIGO"] = $clientes[0]["CLI_CODIGO"];
							$_SESSION["CLI_FAP"] = $clientes[0]["CLI_FAP"];
							$_SESSION["CLI_RAZON_SOCIAL"] = $clientes[0]["CLI_RAZON_SOCIAL"];
							$_SESSION["CLI_CUENTA"] = $clientes[0]["CLI_CUENTA"];
							$_SESSION["CLI_SUBCUENTA"] = $clientes[0]["CLI_SUBCUENTA"];
							$_SESSION["CLI_SUBSUBCUENTA"] = $clientes[0]["CLI_SUBSUBCUENTA"];
							$_SESSION["CLI_FECHA_VIGENCIA"] = $clientes[0]["CLI_FECHA_VIGENCIA"];
							$this->setLayout($_SESSION['RUTA_SITIO'] . "/lib/includes/layout/" . $_LAYOUT . ".php");
							$this->myVista = new index($this);
						} else 	{
								//SI HAY MAS DE UN CLIENTE EN BD, REDIRECCIONAMOS A LA CARGA DE CLIENTE
								require_once($_SESSION['RUTA_SITIO'] . '/app/vistas/ctrlCambioCliente/CambioCliente.php');
								$this->titulo = "Cambio de cliente";
								$comboCliente= $this->armarComboBox($clientes,'CLI_CODIGO','CLIENTE','CLI_CODIGO','Seleccione un valor','');
								$this->comboCliente = str_replace("comboCLI_CODIGO", "CLI_CODIGO", $comboCliente);
								$this->setLayout($_SESSION['RUTA_SITIO'] . "/lib/includes/layout/" . $_LAYOUT . ".php");
								$this->myVista = new CambioCliente($this);
								}
					}
			*/
        } else {
            require_once($_SESSION['RUTA_SITIO'] . '/app/vistas/sesion/sinSucursal.php');
            $this->tituloaviso = $modeloParam->getParametro("MSG_ASIGNAR_SUCURSAL_USUARIO");
            $this->myVista = new sinSucursal($this);
        }
        $this->mostrarPagina();
    }
    public function index2($vista = null)
    {
        $this->setLayout($_SESSION['RUTA_SITIO'] . "/lib/includes/layout/index2.php");
        $this->myVista = new index($this);
        $this->mostrarPagina();
    }
    public function setAno()
    {
        $_SESSION['anoActual'] = $_POST['ano'];
    }
    // show captcha HTML using Securimage::getCaptchaHtml()
    public function loadCaptcha()
    {
        require_once($_SESSION['RUTA_SITIO'] . '/lib/classes/securimage/securimage.php');
        $options = array();
        $options['disable_flash_fallback'] = false; // allow flash fallback
        $options['input_name'] = 'inpname_captcha';
        $options['image_id']   = 'img_captcha';
        $options['input_id']   = 'inp_captcha';
        $cadenaCATPCHA = str_replace("<input", "<input required onfocus='limpiarModal();' ", Securimage::getCaptchaHtml($options));
        return str_replace("Type the text", "Ingrese el resultado", $cadenaCATPCHA);
    }
    // The form processor PHP code
    public function captchaCheck()
    {
        $captcha = strip_tags($_POST['inpname_captcha']);
        $captcha = htmlspecialchars(stripslashes(trim($captcha)));
        $errors = array();  // initialize empty error array

        // Only try to validate the captcha if the form has no errors
        // This is especially important for ajax calls
        if (sizeof($errors) == 0) {
            require_once($_SESSION['RUTA_SITIO'] . '/lib/classes/securimage/securimage.php');
            $securimage = new Securimage();

            if ($securimage->check($captcha) == false) {
                return 'C&oacute;digo de seguridad Captcha incorrecto.';
            } else {
                return "OK";
            }
        }
    }
    public function login()
    {
        $this->_getUserAgent();
        $_SESSION['version'] = "201705171917";
        $_LAYOUT = 'sinSesion.php';
        if ($this->esMobile() === true)
            $_LAYOUT = 'default_mobile.php';
        $this->setLayout($_SESSION['RUTA_SITIO'] . "/lib/includes/layout/" . $_LAYOUT);

        //CHECK PARA CONTROL DE ADMIN Y EXTRANET
        $nombreUsuario = (isset($_POST['nombreUsuario'])) ? $_POST['nombreUsuario'] : "";
        $ret = $this->esAdminyEstaenInternet($nombreUsuario);
        $this->estaeninternet = $ret->estaeninternet;

        //CONTROL CAPTCHA USUARIO ADMIN Y SI ESTA EN INTERNET///////////////////////////////
        $mensajeError = "OK";
        //CAPTCHA SOLO CONTROLADO DESDE INTERNET.
        if (($ret->estaeninternet) && (isset($_POST['nombreUsuario'])) && (isset($_POST['contraseniaUsuario']))) {
            if (isset($_POST["inpname_captcha"]) && $_POST["inpname_captcha"] != "") {
                $mensajeError = $this->captchaCheck();
            } else {
                $mensajeError = 'C&oacute;digo de seguridad Captcha no ingresado.';
            }
        }
        //CONTROL CAPTCHA///////////////////////////////////////////////////////
        if (($mensajeError == "OK") && (isset($_POST['nombreUsuario'])) && ($ret->adminyeninternet)) {
            $mensajeError = "Error de acceso para este tipo de usuario.";
        }
        if ($mensajeError == "OK") {
            $_SESSION["TITULO_SITIO"]  = $this->modelo->getParametro('TITULO_SITIO');
            $_SESSION["TITULO_SITIO2"] = $this->modelo->getParametro('TITULO_SITIO2');

            //SI TENEMOS EN SESION EL USUARIO GENERICO DE MOSAIC NOS LOGUEAMOS Y SETEAMOS EL CLIENTE POR DEFECTO
            if ((isset($_SESSION["USER_GENERICO_MOSAIC"])) && ($_SESSION["USER_GENERICO_MOSAIC"] == 'S')) {
                $_POST['nombreUsuario']      = $this->modelo->getParametro('USER_GENERICO_MOSAIC');
                $_POST['contraseniaUsuario'] = $this->modelo->getParametro('PWD_GENERICO_MOSAIC');

                //ACCION Y CONTROLADOR POR DEFECTO DEL USUARIO MOSAIC, PREGUNTO SI EXISTE
                $CONTROLADOR_DEFAULT_MOSAIC = $this->modelo->getParametro('CONTROLADOR_DEFAULT_MOSAIC');
                $ACCION_DEFAULT_MOSAIC = $this->modelo->getParametro('ACCION_DEFAULT_MOSAIC');

                if (isset($CONTROLADOR_DEFAULT_MOSAIC) && isset($ACCION_DEFAULT_MOSAIC)) {
                    $this->controladorDefault = $CONTROLADOR_DEFAULT_MOSAIC;
                    $this->accionDefault = $ACCION_DEFAULT_MOSAIC;
                }
                if ((isset($_SESSION["controladorMosaic"]) && $_SESSION["controladorMosaic"] != "") && (isset($_SESSION["accionMosaic"]) && $_SESSION["accionMosaic"] != "")) {
                    $this->controladorDefault = $_SESSION["controladorMosaic"];
                    $this->accionDefault = $_SESSION["accionMosaic"];
                    $_SESSION["controladorMosaic"] = "";
                    $_SESSION["accionMosaic"] = "";
                }
                unset($_SESSION['USER_GENERICO_MOSAIC'], $_SESSION['CONTROLADOR_MOSAIC'], $_SESSION['ACCION_MOSAIC']);

                //1.0.2 SI LA SESSION mot ESTA SETEADA, DAMOS PRIORIDAD A LA MISMA

                if ((isset($_SESSION['mot'])) && ($_SESSION['mot'] != "") && (isset($_SESSION['PRIORIZAR_MOSAIC_MOT'])) && ($_SESSION['PRIORIZAR_MOSAIC_MOT'] == "S"))
                    $pCLI_FAP_MOSAIC = $_SESSION['mot'];
                else
                    $pCLI_FAP_MOSAIC = $this->modelo->getParametro('CLI_FAP_DEFAULT_MOSAIC'); //SI EL USUARIO MOSAIC TIENE UN CLIENTE POR DEFECTO LO SETEAMOS

                if (isset($pCLI_FAP_MOSAIC) && $pCLI_FAP_MOSAIC != "") {
                    //SI NO ESTA UN CLIENTE ASOCIADIO EN SESION SELECCIONAMOS AL MENOS UNO
                    require_once($_SESSION['RUTA_SITIO'] . '/app/modelos/modeloCliente.php');
                    $modeloCliente = new modeloCliente();
                    $hash = array("pCLI_FAP" => $pCLI_FAP_MOSAIC);
                    $clientes = $modeloCliente->getClientes($hash);
                    //SI SOLO HAY UN CLIENTE LO PRE CARGAMOS EN SESION
                    if (COUNT($clientes) == 1) {
                        $_SESSION["CLI_RUTA_LOGO"] = $clientes[0]["CLI_RUTA_LOGO"];
                        $_SESSION["CLI_CODIGO"] = $clientes[0]["CLI_CODIGO"];
                        $_SESSION["CLI_FAP"] = $clientes[0]["CLI_FAP"];
                        $_SESSION["CLI_RAZON_SOCIAL"] = $clientes[0]["CLI_RAZON_SOCIAL"];
                        $_SESSION["CLI_CUENTA"] = $clientes[0]["CLI_CUENTA"];
                        $_SESSION["CLI_SUBCUENTA"] = $clientes[0]["CLI_SUBCUENTA"];
                        $_SESSION["CLI_SUBSUBCUENTA"] = $clientes[0]["CLI_SUBSUBCUENTA"];
                        $_SESSION["CLI_FECHA_VIGENCIA"] = $clientes[0]["CLI_FECHA_VIGENCIA"];
                    }
                }
            }
            //LOG_AUDITH_QRY
            $_SESSION["LOG_AUDITH_QRY"]          = $this->modelo->getParametro('LOG_AUDITH_QRY');
            if (isset($_POST['nombreUsuario']) && isset($_POST['contraseniaUsuario'])) {
                $this->exelogin();
                exit;
            }
        } else {
            $this->showErrorLogin($mensajeError);
        }
        $this->myVista = new login($this);
        $this->mostrarPagina();
    }
    private function showErrorLogin($text_error)
    {
        $this->error = $text_error;
        $this->myVista = new login($this);
        $this->mostrarPagina();
        return;
    }
    private function exelogin()
    {
        $aux = new blowfish();
        $archivo = 'lib/includes/datos.xml';
        if (file_exists($archivo)) {
            $datos = simplexml_load_file($archivo);
            $authType = pack("H*", $datos->authType);
            $authType = $aux->decrypt($authType);
        } else {
            $this->error = "No se encuentra el archivo XML de conexion.";
            return false;
        }
        $db = new dbAuthentication();
        $ldap = new ldapAuthentication();
        
        if (isset($_POST["timestamp"]) && $_POST["timestamp"] != '' && abs((int)$_POST["timestamp"] - getdate()[0]) > 10) {
            $_POST["idUser"] = ' ';
        }

        $db->conectar(
            stripslashes($_POST["nombreUsuario"]), 
            $_POST["contraseniaUsuario"], 
            isset($_POST["idUser"]) ? $_POST["idUser"] : ''
        );
        
        if (empty($db->usuario)) {
            // Conecto contra LDAP para validar usuario
            $ldap->conectar(stripslashes($_POST["nombreUsuario"]), $_POST["contraseniaUsuario"]);
        }
        $this->usuario = array_merge($ldap->usuario, $db->usuario);
        if (empty($this->usuario)) {
            if ($db->error != $ldap->error)
                $this->showErrorLogin($db->error . "<br>" . $ldap->error);
            else {
                $this->showErrorLogin($db->error);
            }
            return;
        }
        if ($this->usuario['ELIMINADO'] == 1) {
            $this->showErrorLogin("Usuario " . $this->usuario['LOGIN'] . " eliminado");
            return;
        }
        if ($this->usuario['ACTIVO'] == 0) {
            $this->showErrorLogin("Usuario " . $this->usuario['LOGIN'] . " Desactivado");
            return;
        }
        $perfilesUsuario = array_flip(array_merge(array_flip($ldap->perfiles), array_flip($db->perfiles)));
        //Si el usuario no tiene permisos (no pertenece a ningun grupo de Active
        //Directory permitido para EFT) se rechaza.
        if (empty($perfilesUsuario) && $this->usuario['ES_ADMIN'] == 0) {
            $this->showErrorLogin("No tiene permisos suficientes para ingresar a la aplicacion--.");
            return;
        }
        $perfilesDb = $this->modelo->getMisPerfiles($_POST["nombreUsuario"]);
        // actualizo los perfiles del usuario en la base de datos
        foreach ($perfilesDb as $id => $perfil) {
            if (isset($perfilesUsuario[$id])) { // el perfil existe en la base y ldap
                unset($perfilesUsuario[$id]);
                unset($perfilesDb[$id]);
            }
        }
        $this->usuario = $this->modelo->getUsuario(stripslashes($_POST["nombreUsuario"]));
        if (count($perfilesDb)) { //hay en la base de datos que no hay en ldap, los borro
            foreach ($perfilesDb as $id => $perfil)
                $this->modelo->delUsuarioPerfil($this->usuario['ID_USUARIO'], $id);
        }
        if (count($perfilesUsuario)) { //no hay en la base de datos que hay en ldap, los agrego
            foreach ($perfilesUsuario as $id => $perfil)
                $this->modelo->addUsuarioPerfil($this->usuario['ID_USUARIO'], $id);
        }
        //checkeo las sesiones activas del usuario
        if ($this->maxSesionesUsuario($this->usuario)) {
            $this->showErrorLogin("Existe un usuario ya logueado con el mismo nombre (" . $_POST["nombreUsuario"] . ")<br>Por favor intente nuevamente más tarde.");
            return;
        }
        $this->modelo->updLastLogin($this->usuario['LOGIN']);
        $_SESSION["ck_usrnombre"] = $this->usuario['NOMBRE'];
        $_SESSION['ck_usrId'] = $this->usuario['ID_USUARIO'];
        $_SESSION["ck_usrUsername"] = $_POST["nombreUsuario"];
        $_SESSION["ck_usrPassword"] = $_POST["contraseniaUsuario"];
        $_SESSION["ck_usrTime"] = time();
        $_SESSION["ck_ldap"] = $this->usuario['LDAP'];
        $_SESSION["ck_sucursal"] = $this->usuario['SUC_CODIGO_PLANTA'];
        $cli_franquicia = $this->modelo->getClienteFranquicia($_SESSION["ck_sucursal"]);
        $_SESSION['cli_franquicia'] = (is_null($cli_franquicia)) ? '-' : $cli_franquicia;
        //VERSIONADO PHP Y SQL
        $_SESSION["php_version"] = $this->app_PHP_VERSION;
        //CADA VEZ QUE SE CAMBIA UN SQL Y SE ENVIA AL DBA SE DEBE CAMBIAR LA VERSION Y MANDAR EL SP QUE TIENE LA VERSION DE DESARROLLO.
        $_SESSION["db_version"] = $this->modelo->getDbVersion();
        //END VERSIONADO PHP Y SQL
        if ((isset($this->usuario['SUC_CODIGO_PLANTA'])) && ($this->usuario['SUC_CODIGO_PLANTA'] != "")) {
            require_once($_SESSION['RUTA_SITIO'] . '/app/modelos/modeloZona.php');
            $modeloZona = new modeloZona();
            $hash = array("pSUC_CODIGO_PLANTA" => $this->usuario['SUC_CODIGO_PLANTA']);
            $resultado_zona = $modeloZona->getSucursalesAsigna($hash);
            $_SESSION["ck_sucursal_descripcion"] = $resultado_zona[0]["SUC_DESCRIPCION"];
            $_SESSION["ck_sucursal_nis"] = $resultado_zona[0]["SUC_NIS"];
            $_SESSION["ck_sucursal_punto_vta"] = $resultado_zona[0]["SUC_PUNTO_VTA"];
            $_SESSION["ck_sucursal_suc_secuenciador"] = $resultado_zona[0]["SUC_SECUENCIADOR"];
            $_SESSION["ck_sucursal_planta_nis_desc"] = $resultado_zona[0]["SUCURSAL"];
        }
        $this->initSesion($this->usuario);

        if (isset($_POST["idUsuario"])) {
            return 1;
        }
?>
        <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
        <html xmlns="http://www.w3.org/1999/xhtml">

        <body>
            <form name="frmMenu" id="frmMenu" method="post" action="index.php">
                <input type="hidden" name="controlador" id="controlador" value="<?php echo $this->controladorDefault; ?>" />
                <input type="hidden" name="accion" id="accion" value="<?php echo $this->accionDefault; ?>" />
                <input type="hidden" name="menuSec" id="menuSec" value="false" />
            </form>
            <script>
                document.frmMenu.submit();
                //document.getElementById("frmMenu").noValidate = true;
                //document.getElementById("frmMenu").submit();
            </script>
        </body>

        </html>
<?php
        exit;
    }
    /**
     * Checkea que exista el usuario y que la clave sea correcta
     * Si se envia grupo checkea que el usuario pertenezca  al grupo
     * @param string $user
     * @param string $pass
     * @param string $group Si el pronombre ni la planta
     * @return boolean
     */
    public function chkUserInGroup($user, $pass, $group = null)
    {
        $aux = new blowfish();
        $archivo = 'lib/includes/datos.xml';
        if (file_exists($archivo)) {
            $datos = simplexml_load_file($archivo);
            $authType = pack("H*", $datos->authType);
            $authType = $aux->decrypt($authType);
        } else {
            $this->error = "No se encuentra el archivo XML de conexion.";
            return false;
        }
        $db = new dbAuthentication();
        $ldap = new ldapAuthentication();
        $db->conectar(stripslashes($user), $pass);
        if (empty($db->usuario)) {
            // Conecto contra LDAP para validar usuario
            $ldap->conectar(stripslashes($user), $pass);
        }
        $this->usuario = array_merge($ldap->usuario, $db->usuario);
        if (empty($this->usuario)) {
            return false;
        }
        if (is_null($group))
            return true;
        $perfilesUsuario = array_merge(array_flip($ldap->perfiles), array_flip($db->perfiles));
        if (isset($perfilesUsuario[$group]))
            return true;
        return false;
    }
    /**
     * guarda en la base de datos el inicio de Sesion
     *
     * @param array $usuario
     * @author Roberto Gimenez
     * @since 2011-12-01
     */
    private function initSesion($usuario)
    {
        while ($this->modelo->initSesion($usuario) != 'ok') {
            session_regenerate_id();
        }
    }
    /**
     * checkea si el usuario alcanzo la máxima cantidad de logueos del usuario
     *
     * @param array $usuario
     * @return boolean true si no puede loguearse
     * @author Roberto Gimenez
     * @since 2011-12-01
     */
    private function maxSesionesUsuario($usuario)
    {
        $activas = $this->modelo->getSesionesActivas($usuario);
        $max = $this->modelo->getMaxSesionesUsuario($usuario);
        return $activas >= $max;
    }
    /**
     * Mantiene viva la sesion actualizando el campo keepalive
     * El javascript comunes.js envia un query
     * cada 1 minuto para manterner viva la sesion
     *
     * @author Roberto Gimenez
     * @since 2011-12-01
     */
    public function keepAlive()
    {
        $ret = new stdClass();
        $this->modeloParam = new ModeloParametros();
        include_once $_SESSION['RUTA_SITIO'] . "/lib/includes/layout/vistaAjax.php";
        $this->setLayout($_SESSION['RUTA_SITIO'] . "/lib/includes/layout/ajax.php");
        if ((time() - $_SESSION["ck_usrTime"]) > ($this->modeloParam->getParametro("TIME_OUT") * 60)) {
            //echo (time() - $_SESSION["ck_usrTime"]);
            //echo $this->modeloParam->getParametro("TIME_OUT") * 60; 
            $this->acredit->limpiarVariables();
            $ret->status = 'Su sesión ha vencido';
            $ret->status2 = 'Su sesion ha vencido';
            $ret->status3 = 'HIDDEN_SIN_SESION_HIDDEN';
        } else {
            $ret->debug = $_POST;
            $ret->debug['ck_usrTime'] = $_SESSION['ck_usrTime'];
            $modelo = new ModeloSesion();
            $ret->status = $modelo->updKeepAlive();
        }
        if ($ret->status != 'ok') {
            $ret->error = $ret->status;
            $ret->status = 'error';
        }
        $ret->info = session_id();
        $this->out = json_encode($ret);
        $this->myVista = new vistaAjax($this);
        $this->mostrarPagina();
    }
    private function exeLogout()
    {
        $this->modelo->closeSesion($this->usuario);
        if (isset($_SESSION["ck_usrUsername"]))
            $this->modelo->logout($_SESSION["ck_usrUsername"]);
        session_destroy();
        $this->acredit->limpiarVariables();
        $this->usuario = null;
    }

    public function usuarioLogueado()
    {
        $this->showUsuarioLogueado("Sesi&oacute;n de usuario activa", "Se encontr&oacute; una sesi&oacute;n de usuario activa. Debe ingresar nuevamente al sistema");
    }
    public function errorvalidandoUsuario($error)
    {
        $this->showUsuarioLogueado("Error validando sesi&oacute;n de usuario", $error);
    }
    private function showUsuarioLogueado($title, $error_param)
    {
        require_once($_SESSION['RUTA_SITIO'] . '/app/vistas/sesion/usuarioLogueado.php');
        $this->setLayout($_SESSION['RUTA_SITIO'] . "/lib/includes/layout/sinSesion.php");
        $this->error = $error_param;
        $this->titulo = $title;
        $this->exeLogout();
        $this->myVista = new usuarioLogueado($this);
        $this->mostrarPagina();
    }
    public function logout()
    {
        $this->setLayout($_SESSION['RUTA_SITIO'] . "/lib/includes/layout/sinSesion.php");
        $this->exeLogout();
        $this->login();
    }
    public function sinpermiso()
    {
        $this->acredit = new Acredit();
        $this->myModelo = new modeloSesion();
    }
    public function noAccionDep()
    {
        $this->webroot = $_SESSION['RUTA_SITIO'];
        $this->setLayout($_SESSION['RUTA_SITIO'] . "/lib/includes/layout/sinSesion.php");
        $this->modelo->logout($_SESSION["ck_usrUsername"]);
        $this->acredit->limpiarVariables();
        $this->showErrorLogin('No tiene permisos para realizar esta acción, verificar acciones dependientes');
    }
    public function esMobile()
    {
        //SI ES UN DISPOSITIVO MOVIL Y FORZAMOS AL MENU(controlador) EN MODO html5 LE ASIGNAMOS UNA VISTA MOBILE
        $uagent = new Mobile_Detect();
        if ($uagent->isMobile() === true) return true;
        else return false;
    }
    public function nologueado()
    {
        $this->webroot = $_SESSION['RUTA_SITIO'];
        //SI ES UN DISPOSITIVO MOVIL Y FORZAMOS AL MENU(controlador) EN MODO html5 LE ASIGNAMOS UNA VISTA MOBILE
        $_LAYOUT = 'sinSesion.php';
        if ($this->esMobile() === true)
            $_LAYOUT = 'default_mobile.php';
        $this->setLayout($_SESSION['RUTA_SITIO'] . "/lib/includes/layout/" . $_LAYOUT);
        $this->modelo->logout($_SESSION["ck_usrUsername"]);
        $this->acredit->limpiarVariables();
        $this->showErrorLogin('Debe ingresar nuevamente al sistema');
    }
    //Necesito saber si el navegador es IE apra controlar los PDF's
    function _getUserAgent()
    {
        $userAgent = $_SERVER['HTTP_USER_AGENT'];
        $nav = self::NAV_OTRO;
        if (preg_match('/MSIE/i', $userAgent)) {
            $nav = self::NAV_IE;
        } elseif (preg_match('/Firefox/i', $userAgent)) {
            $nav = self::NAV_FIREFOX;
        }
        $_SESSION['NAVEGADOR'] = $nav;
        return;
    }
}
?>