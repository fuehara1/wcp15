<?php
/**
 * @author N/A
 * @version 1.0.1
 * @modifications
 * 27/04/2017 - GCar - 1.0.1 - Se agrega Mobile_Detect para saber si es un dispositivo mobile o no.
 * 
 */
require_once($_SESSION['RUTA_SITIO'] . '/app/modelos/modeloParametros.php');
require_once($_SESSION['RUTA_SITIO'] . '/app/modelos/modeloTextos.php');
require_once($_SESSION['RUTA_SITIO'] . '/lib/includes/conn.inc.php');
require_once($_SESSION['RUTA_SITIO'] . '/lib/includes/Mobile_Detect.php');
require_once($_SESSION['RUTA_SITIO'] . '/lib/classes/auth.class.php');
require_once($_SESSION['RUTA_SITIO'] . '/lib/classes/acredit.class.php');

if (isset($_POST['controlador'])) {
    $_CONTROLADOR = $_POST['controlador'];
    if (isset($_POST['accion'])) {
        $_ACCION = $_POST['accion'];
    }
} else {
    $_CONTROLADOR = $ruta_default;
    $_ACCION = $accion_default;
}
$modeloTextos = new ModeloTextos(); 
$txtlng = $modeloTextos->getTextosDefault();
$txtlngfile = $modeloTextos->getTextosScript($_CONTROLADOR, $_ACCION);

$modeloParam = new ModeloParametros();
$tipomenu = $modeloParam->getParametro("MENU_EN_TODAS");

//SI ES UN DISPOSITIVO MOVIL Y FORZAMOS AL MENU(controlador) EN MODO html5 LE ASIGNAMOS UNA VISTA MOBILE
$uagent = new Mobile_Detect();
if ( ($uagent->isMobile() === true) && (isset($_POST["parametros"]) && strpos($_POST["parametros"],"html5") !== false) )
$tipomenu = 99;

switch ($tipomenu){
    case 0:
        $_LAYOUT = 'default'; //menú vertical solo en página de inicio
        break;
    case 1:
        $_LAYOUT = 'default2'; //menú vertical en todas las páginas
        break;
    case 2:
        $_LAYOUT = 'default3'; //menú horizontal en todas las páginas
        break;
    case 99:
        $_LAYOUT = 'default_mobile'; //menú horizontal en todas las páginas
        break;
}
$authInc = new AuthInc($_CONTROLADOR, $_ACCION);
if (!$authInc->estaHabilitado()) {
    if ($debug != 0) echo "<br>No está habilitado para realizar esta acción";
    $_CONTROLADOR = "sesion";
    $_ACCION = "noAccionDep";
}
$acredit = new Acredit();
if ($authInc->deboValidarAcredit($_CONTROLADOR, $_ACCION) && !$acredit->esUsuarioBienLogueado()) {
     if ($debug != 0) echo "<br>No está logueado";
    $_CONTROLADOR = "sesion";
    $_ACCION = "nologueado";
}
if (file_exists("app/controladores/" . $_CONTROLADOR . ".php")) {
    require_once("app/controladores/" . $_CONTROLADOR . ".php");
    if (file_exists("app/vistas/" . $_CONTROLADOR . "/" . $_ACCION . ".php")) {
        require_once("app/vistas/" . $_CONTROLADOR . "/" . $_ACCION . ".php");
    }
}elseif(file_exists("app/sitio/controladores/" . $_CONTROLADOR . ".php")){	
	require_once("app/sitio/controladores/" . $_CONTROLADOR . ".php");
    if (file_exists("app/sitio/vistas/" . $_CONTROLADOR . "/" . $_ACCION . ".php")) {
        require_once("app/sitio/vistas/" . $_CONTROLADOR . "/" . $_ACCION . ".php");
    }
} else {
    echo "<br><br>No existe el controlador " . $_CONTROLADOR;
    die();
}
if ($debug != 0)
    echo "<br>conntrolador: $_CONTROLADOR , accion: $_ACCION , layout: $_LAYOUT";
$myControlador = null;
$myControlador = new $_CONTROLADOR();

$myControlador->setLayout($_SESSION['RUTA_SITIO_FOR_ACREDIT'] . "/lib/includes/layout/" . $_LAYOUT . ".php");
$myControlador->$_ACCION();
$conn->disconnect();
?>