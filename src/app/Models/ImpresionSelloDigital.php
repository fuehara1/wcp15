<?php

namespace App\Models;

require_once('../lib/tcpdf/tcpdf.php');
use lib\tcpdf\tcpdf.php as TCPDF;

/**
 * @description Clase para la impresion de rotulos
 * @autor JURAN
 * @version 2.0.0
 * @since 2024-05-08
 * @modifications - JURAN
 *
 *
 */
//PDF CLASS//////////////////////////////////////////////////////////////////////////////////////
require_once('../lib/tcpdf/config/lang/spa.php');
require_once('../lib/tcpdf/tcpdf.php');     

class MYPDF_SELLO_DIGITAL extends TCPDF {
    protected $header_array = array();
    protected $width_square = 90;
    protected $height_square = 163;
    protected $width_linea = 106;
    protected $groupPages = true;
    protected $datos = array();
    protected $CRON_IMP_MASIVA_ROTULO = "N"; //VARIABLE PARA IMPRESION MASIVA POR TERMINAL (S EN MODO TERMINAL/CRON)
    
    //SETTER, GETTERS
    public function setHeaderArray($ha = array()) {
        $this->header_array = $ha;
    }
    public function setDatos($datos) {
        $this->datos = $datos;
    }
    public function setCRON_IMP_MASIVA_ROTULO($dato) {
        $this->CRON_IMP_MASIVA_ROTULO = $dato;
    }
    public function getCRON_IMP_MASIVA_ROTULO() {
        return $this->CRON_IMP_MASIVA_ROTULO;
    }
    public function setGroupPages($gp){
        $this->groupPages = $gp;
    }
    public function getDatos(){ return $this->datos; }

    public function printDatos()
    {
        $max_longitud_cadena = 23;
        $bordes = 0;
        $posX = 0;
    //------------------------  DENOMINACION DEL SERVICIO  ---------------------------------------//
        $this->SetFont('helvetica','', 7);
        $this->setY(6);
        $this->setX($posX + 4);
        $this->MultiCell(50, 5 , substr($this->datos["DENOM_SERVICIO"], 0, $max_longitud_cadena), $bordes, 'L');

        if (strlen($this->datos["DENOM_SERVICIO"]) > $max_longitud_cadena) {
            $this->setY(27);
            $this->setX($posX + 4);
            $this->MultiCell(50, 5 , substr($this->datos["DOMICILIO_FRAN"], 23, $max_longitud_cadena-1), $bordes, 'L');
        }

    //----------------------  CANTIDAD REIMPRESIONES---------------------------------------------//
        $this->setY(6);
        $this->SetFont('helvetica', 'b', 10);
        $this->setX($posX + 59);
        $this->MultiCell(20, 2, 'R' . strtoupper($this->datos["CANT_REIMPRE"]), 0, 'L');

    //------------------------  CLIENTE  ----------------------------------------------------------//                
        $this->setY(20);
        $this->setX($posX + 4);
        $this->SetFont('helvetica', 'b', 9);
        $this->MultiCell(50, 5, $this->datos["NIS_FRANQUICIA"], $bordes, 'B');

        $this->setY(20);
        $this->setX($posX + 7);
        $this->SetFont('helvetica','b', 9);
        $this->MultiCell(40, 6, $this->datos["CLIENTE"], $bordes, 'C');

    //------------------------  DOMICILIO FRANQUICIA  ----------------------------------------------//
        $this->SetFont('helvetica','', 7);
        $this->setY(24);
        $this->setX($posX + 4);
        $this->MultiCell(50, 5 , substr($this->datos["DOMICILIO_FRAN"], 0, $max_longitud_cadena), $bordes, 'L');

        if (strlen($this->datos["DOMICILIO_FRAN"]) > $max_longitud_cadena) {
            $this->setY(27);
            $this->setX($posX + 4);
            $this->MultiCell(50, 5 , substr($this->datos["DOMICILIO_FRAN"], $max_longitud_cadena, 22-1), $bordes, 'L');
        }

    //------------------------  QR CODE  ----------------------------------------------//
        $this->setY(15);
        $this->setX($posX + 40);
        $style = array(
            'border' => false,
            'padding' => 0,
            'fgcolor' => array(0,0,0),
            'bgcolor' => false
        );
        
        //$txtqr = $this->datos["TN"] . "|" . $this->datos["TIPOENTREGA"] . "|" . $this->datos["PROVINCIA_DES"] . "|" . $this->datos["CP_DES"];
        $txtqr = "Pendiente de Definición...";
        $this->write2DBarcode($txtqr, 'QRCODE,H', $this->getX(), $this->getY(), 28, 28, $style,    'N');

    //------------------------  BLK HORARIO  ----------------------------------------------//    
        $this->SetFont('helvetica', '', 7);
        $this->setY(38);
        $this->setX($posX + 4);
        $this->MultiCell(50, 5 , $this->datos["BLK_HORARIO"], $bordes, 'L');
    
    //------------------------  DIGITO VERIFICADOR  ----------------------------------------------//    
        $this->SetFont('helvetica', '', 7);
        $this->setY(41);
        $this->setX($posX + 4);
        $this->MultiCell(50, 5 , $this->datos["DIGITO_VERIF"], $bordes, 'L');
        
    //------------------------  LETRA TIPO PRODUCTO  -------------------------------------//
        $posy = 54;
        $this->setY(33);
        $this->setX($posX + 26);
        $this->setImageScale(5); //-- 8
        $ruta_img = $_SESSION['RUTA_SITIO'] . '/app/webroot/img/';

        if ($this->CRON_IMP_MASIVA_ROTULO == "S") {
            $ruta_img = dirname(__FILE__) . '/../../app/webroot/img/';
        }

        $this->Image($ruta_img . ($this->datos["PRODU_LOGO"] ?: 'LetraP.png'));
        // $this->lineaSep(0.3);

    //------------------------  CODIGO DE BARRAS T&T  -------------------------------------//
        $this->setY(45);
        $this->setX($posX + 4);
        $xres = 0.35;
        //usar C39 o C128
        $estilo = array();
        $estilo["align"] = "C";
        $estilo["stretch"] = false;
        $estilo["border"] = false;
        $this->write1DBarcode($this->datos["TYT_SINAR"], 'C128', $this ->getX(), $this->getY() , ($this->width_linea - 42) , 8, $xres, $estilo);
        
    //------------------------  T&T CONAR -------------------------------------//
        $this->SetFont('helvetica', 'b', 11);
        $this->setY(55);
        $this->setX($posX + 0);
        $this->MultiCell(80, 5, $this->datos["TYT_CONAR"], $bordes, 'C');     
    }

    public function lineaSep($lw = 0.7, $widthLinea = ""){
        if ($widthLinea == "") $widthLinea = $this->width_linea;
        $this->setY($this->getY());
        $this->setX(20);
        $this->SetLineWidth($lw);
        $this->Line($this->getX(), $this->getY(), $widthLinea, $this->getY());  
    }

    /*
    Metodo para el recorte de una cadena, el segundo parametro es la longitud
    que se desea recortar.
    REQUIERE: $largo = valor entero.
    */
    public function acortarCadena($cadena, $largo)
    {
        return substr($cadena, 0, $largo);
    }
}
//END PDF CLASS//////////////////////////////////////////////////////////////////////////////////
class ImpresionSelloDigital {

    /*
    @description Clase que imprime las piezas impuestas y no imp de una OT
    @parameters
        $estructPIEs:   Es un array en el cual se especifican los datos de la OT, los paquetes y la cantidad de copias
                        Ej: $estructPIEs[] = array("datos"=>$datos,"piezasimp"=>$piezasimp,"piezasnoimp"=>$piezasnoimp,"copias"=>2);
        $datos:         Es un hash en el cual se especifican datos como si la impresion es agrupada por nro de paginas, el titulo de la impresion etc.
                        Ej: $datos = array("agrupado"=>true,"tituloimp"=>"OT_20160212");
    */
    public function imprimirRotulo($estructPIEs = array(), $datos = array(), $pdf_folder = "pdffiles")
    {
        $salidaPagina = 'P'; //LANDSCAPE POR DEFECTO
        
        if ( (isset($datos)) && (isset($datos["SALIDA_PAGINA"])) ) { 
            $salidaPagina = $datos["SALIDA_PAGINA"];
        }
        $pdf = new MYPDF_SELLO_DIGITAL($salidaPagina);

        $margen = $pdf->getPageWidth() * .05;
        $pdf->SetMargins($margen, 30, $margen,true);
        $pdf->SetAutoPageBreak(TRUE, 0); //Parametro 0 remueve el margin bottom
        
        if ( (isset($datos)) && (isset($datos["agrupado"])) ) { 
            $pdf->setGroupPages($datos["agrupado"]); //PERMITE AGRUPAR LAS PAGINAS POR COPIAS
        }
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(true);
            
        if ( (isset($datos)) && (isset($datos["CRON_IMP_MASIVA_ROTULO"])) ) { 
            $pdf->setCRON_IMP_MASIVA_ROTULO($datos["CRON_IMP_MASIVA_ROTULO"]);
        }
        $pCRON_IMP_MASIVA_ROTULO = $pdf->getCRON_IMP_MASIVA_ROTULO();
        
        for ($z=0;$z<COUNT($estructPIEs);$z++){
            //FOR DE CANTIDAD DE COPIAS
            if (!isset($estructPIEs[$z]["copias"])) $estructPIEs[$z]["copias"] = 1;
            
            for ($j=1;$j<=$estructPIEs[$z]["copias"];$j++){
                //SETTERS
                $pdf->setDatos($estructPIEs[$z]["datos"]); //Seteamos los datos de la OT
                
                //IMPRESION
                $pdf->startPageGroup(); //Iniciamos el grupo
                $pdf->AddPage($salidaPagina);
                $pdf->printDatos();
            }   
        }
        
        $cadenaOT = "";
        if (COUNT($estructPIEs) > 1)
        $cadenaOT = "MULTI";
        else $cadenaOT = $estructPIEs[0]["datos"]["TN"];
        
        //$tit = "ImpresionRotulo" . date("dmYHis");
        $tit = "ImpresionRotulo_" . $cadenaOT . "_" . date("dmY") . "_" . date("His");
        if ( (isset($datos)) && (isset($datos["tituloimp"])) ) { 
            $tit = $datos["tituloimp"]; //TITULO DEL ARCHIVO
        }
        
        ob_start();
        $salida = "D";
        if ( (isset($datos)) && (isset($datos["salida"])) ) { 
            $salida = $datos["salida"]; 
        }
        if ($salida == "F"){
            if ($pCRON_IMP_MASIVA_ROTULO == "S"){
                $ruta = dirname(__FILE__) . "/../../" . $pdf_folder . "/" . $tit . '.pdf';
                $rutaweb = dirname(__FILE__) . "/../../" . $pdf_folder . "/" . $tit . '.pdf';
                $destino = $datos["DEST_PATH"] . $tit . '.pdf';
                $pdf->Output($ruta, $salida);
                if (isset($datos["DEST_PATH"]) && $datos["DEST_PATH"] != ""){
                    rename($ruta, $destino);
                    if (isset($datos["B_ESHTTP"]) && $datos["B_ESHTTP"] === true)
                    echo "Moviendo: " . $ruta . " -> " . $destino . "<br>\n";
                }
            }else   {
                    $ruta = $_SESSION['RUTA_SITIO'] . "/" . $pdf_folder . "/" . $tit . '.pdf';
                    $rutaweb = "/" . $pdf_folder . "/" . $tit . '.pdf';
                    $pdf->Output($ruta, $salida);
                    echo $rutaweb;
                    }
        } else  {
                $pdf->Output($tit . '.pdf', $salida); //D LO FUERZA QUE DESCARGUE, PARAMETRO I LO MUESTRA EN EL BROWSER
                $this->out = ob_get_clean();
                }
    }
}