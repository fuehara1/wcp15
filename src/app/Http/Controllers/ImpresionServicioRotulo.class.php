<?php
namespace App\Http\Controllers;
use App\comunes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Zizaco\Entrust\EntrustFacade as Entrust;
use App\Http\Controllers\Redirect;
use App\Models\Permission;
use App\Models\Role;
use Route;
/**
 * @description Clase para la impresion de rotulos
 * @autor MAV
 * @version 2.0.0
 * @since 2017-06-12
 * @modifications version GCar -Original-
 *
 *
 */
//PDF CLASS//////////////////////////////////////////////////////////////////////////////////////
require_once('../lib/tcpdf/config/lang/spa.php');
require_once('../lib/tcpdf/tcpdf.php');		

class MYPDF_ROTULO extends TCPDF {
    protected $header_array = array();
	protected $width_square = 86;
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
	public function printDatos(){
		
		//CONTENEDOR CUADRADO PRINCIPAL////////////////////////////////////////////////////////
		$posy = 21;
    //$posy = 1;
		$this->setY($posy);
		$this->setX(20);
    //$this->setX(0);	
		$bordes = 1;
		$this->SetLineWidth(0.3);
		$this->MultiCell($this->width_square, $this->height_square , "", $bordes, 'C');
	
		//LOGOS///////////////////////////////////////////////////////////////////////////////
		$posy += 3;
		$this->setY($posy);
		$this->setX(22);
    //$this->setX(2);
		$bordes = 0;
		$this->setImageScale(8);
		$ruta_img = $_SESSION['RUTA_SITIO']. 'public/img/';
		
		if ($this->CRON_IMP_MASIVA_ROTULO == "S"){
			$ruta_img = dirname(__FILE__) . '/../../public/img/';
		}
       	$this->Image($ruta_img . 'logohome2.jpg');
		
		if (isset($this->datos["CLI_RUTA_LOGO"]) && $this->datos["CLI_RUTA_LOGO"] != "") {
			$ruta_log_cli = $ruta_img . 'logos/' . $this->datos["CLI_RUTA_LOGO"];
			if (file_exists($ruta_log_cli)){
				$this->setImageScale(2.3);
				//$this->setY($posy-2);
				$this->setX(89);
        //$this->setX(69);
				$this->Image($ruta_log_cli);
			}
		}
		
	
		$this->SetFont('helvetica', '', 10);
		
		//QRCODE/////////////////////////////////////////////////////////////////////
		$posy += 10;
		$this->setY($posy);
		$style = array('border' => false,'padding' => 0,'fgcolor' => array(0,0,0),'bgcolor' => false);
		//     write2DBarcode($text,			$type	 , $x ,           $y, $w, $h, $style, $align, $distort = boolean);
		if($this->datos['CP_DEST']!=''){
			$cp=$this->datos['CP_DEST'];
		}else{
			$cp=9999;
		}
		$txtqr =  "|"  . "|" . "|" . $this->datos["DESTINOS"] . "|" . $cp . "|" . $this->datos["ENCAMINAMIENTO"];
		$this->write2DBarcode($txtqr, 'QRCODE,H', 23, $this->getY(), 20, 20, $style,    'N');
    //$this->write2DBarcode($txtqr, 'QRCODE,H', 3, $this->getY(), 20, 20, $style,    'N');
	
		//CAMPOS DE RECUADRO SUPERIOR DERECHA/////////////////////////////////////////////////////
		$posy += 0.5;
		$this->setY($posy);
		$this->setX(47);
    //$this->setX(27);
		$bordes = 1;
		$this->MultiCell(10, 12 , "", $bordes, 'C');
		
		$this->setY($posy + 4);
		$this->setX(46);//47
    //$this->setX(27);
    $this->SetFont('helvetica', 'b', 11);
		$this->MultiCell(12, 12 , strtoupper($this->datos["SUC_ENTREGA"]), 0, 'C');
		
		$this->SetFont('helvetica', '', 10);		
		$this->setY($posy);
		$this->setX(85);
		$this->MultiCell(19, 12 , "", $bordes, 'C');
		
		$this->setY($posy + 4);
		$this->setX(85.5);
		$this->MultiCell(14, 10 , $this->datos["TIPOENTREGA"], 0, 'L');
		
		$this->SetFont('helvetica', 'b', 14);//10
		$this->setY($posy + 3);
		$this->setX(95.5);
		$this->MultiCell(9, 10 , $this->datos["DESTINOS"], 0, 'L');
		
		$posy += 14;
		
		/*$this->setY($posy);
		$this->setX(47);
		$this->MultiCell(57, 4 , "", $bordes, 'C');*/
		
		$this->SetFont('helvetica', '', 9);
		$this->setY($posy);
		$this->setX(47);
		$this->MultiCell(57, 4 , "PESO: ", 0, 'C');
		
		$this->SetFont('helvetica', '', 9);
		$this->setY($posy+3);
		$this->setX(57);
		$this->MultiCell(62, 4 , $this->datos["PESO_PROD"], 0, 'C');
		
		$this->SetFont('helvetica', '', 9);
		$this->setY($posy+3);
		$this->setX(67);
		$this->MultiCell(62, 4 , " KG", 0, 'C');
		
		//DESTINATARIO///////////////////////////////////////////////////////////////////
		$bordes = 0;
		$posy += 4; //9
		$this->SetFont('helvetica', 'b', 9);
		$this->setY($posy);
		$this->setX(22);
		$this->MultiCell(80, 5 , "DESTINATARIO", $bordes, 'L');
		
    $this->SetFont('helvetica', '', 9);
    if ($this->is_uppercase($this->datos["NOAP_DEST"]) == 0) {
      if (strlen($this->datos["NOAP_DEST"]) > 33) {
        $this->SetFont('helvetica', '', 8);	
      }	
    }
		$bordes = 0;
		$posy += 4;
		$this->setY($posy);
		$this->setX(22);
		$this->MultiCell(80, 5 , $this->datos["NOAP_DEST"], $bordes, 'L');
		$calleDestino = "";
	if($this->datos['DESTINOS']!='ES'){
		$calleDestino = $this->datos["CALL_DEST"]." ".$this->datos["ALT_DEST"];
		if($this->datos['DPTO_DEST']!=''){
			$calleDestino.=" ".$this->datos['DPTO_DEST'];
			if($this->datos['PISO_DEST']!=''){
				$calleDestino.=":".$this->datos['PISO_DEST'];
			}
		}
	}	
	
		
    $this->SetFont('helvetica', '', 9);
    if ($this->is_uppercase($calleDestino) == 0) {
      if (strlen($calleDestino) > 33) {
        $this->SetFont('helvetica', '', 8);	
      } elseif (strlen($calleDestino) > 44) {
        $this->SetFont('helvetica', '', 7);	
      }  	
    } else {
      if (strlen($calleDestino) > 52) {
        $this->SetFont('helvetica', '', 8);	
      }	
    }
		$posy += 4;
		$this->setY($posy);
		$this->setX(22);
		$this->MultiCell(80, 5 , $calleDestino, $bordes, 'L');
		
    $this->SetFont('helvetica', '', 9);
    if ($this->is_uppercase($this->datos["OBS_DEST"]) == 0) {
      if (strlen($this->datos["OBS_DEST"]) > 33) {
        $this->SetFont('helvetica', '', 8);	
      }	
    }
		$posy += 4;
		$this->setY($posy);
		$this->setX(22);
		$this->MultiCell(80, 5 , $this->datos["OBS_DEST"], $bordes, 'L');
		
		$this->SetFont('helvetica', 'b', 9);
		$posy += 4;
		$this->setY($posy);
		$this->setX(22);
		$this->MultiCell(80, 5 , "CP: " . $this->datos["CP_DEST"], $bordes, 'L');
		
		$this->SetFont('helvetica', '', 9);
    if ($this->is_uppercase($this->datos["LOC_DEST"]) == 0) {
      if (strlen($this->datos["LOC_DEST"]) > 33) {
        $this->SetFont('helvetica', '', 8);	
      }  	
    }
		$posy += 4;
		$this->setY($posy);
		$this->setX(22);
		$this->MultiCell(80, 5 , $this->datos["LOC_DEST"], $bordes, 'L');
    
    $this->SetFont('helvetica', '', 9);
		$posy += 4;
		$this->setY($posy);
		$this->setX(22);
		$this->MultiCell(80, 5 , $this->datos["PROV_DEST"], $bordes, 'L');
		
		$posy += 7;
		$this->setY($posy);
		$this->lineaSep(0.3);
		
		//CODIGO DE BARRA DEL TN////////////////////////////////////////////////////////////
		$posy += 2;
		$this->SetFont('helvetica', 'b', 9);
		$this->setY($posy);
		$this->setX(25);
		$this->MultiCell(80, 5 , 'Código de Encaminamiento:', $bordes, 'L');
		
		$posy += 10;
		$this->SetFont('helvetica', 'b', 11);
		$this->setY($posy);
		$this->setX(22);
		$this->MultiCell(80, 5 , $this->datos["ENCAMINAMIENTO"], $bordes, 'C');
		
		$posy += 7;
		$this->setY($posy);
		$this->lineaSep(0.3);
		
		//REMITENTE/////////////////////////////////////////////////////////////////
		$bordes = 0;
		$posy += 3;
		$this->SetFont('helvetica', 'b', 9);
		$this->setY($posy);
		$this->setX(22);
		$this->MultiCell(80, 5 , "REMITENTE", $bordes, 'L');
				
		$this->SetFont('helvetica', '', 9);
    if ($this->is_uppercase($this->datos["NOAP_ORIG"]) == 0) {
      if (strlen($this->datos["NOAP_ORIG"]) > 33) {
        $this->SetFont('helvetica', '', 8);	
      }  	
    }
		$bordes = 0;
		$posy += 4;
		$this->setY($posy);
		$this->setX(22);
		$this->MultiCell(80, 5 , $this->datos["NOAP_ORIG"], $bordes, 'L');
		
		$calleRemitente = $this->datos["CALL_ORIG"]." ".$this->datos["ALT_ORIG"];
		if($this->datos['DPTO_ORIG']!=''){
			$calleDestino.=" ".$this->datos['DPTO_ORIG'];
			if($this->datos['PISO_ORIG']!=''){
				$calleDestino.=":".$this->datos['PISO_ORIG'];
			}
		}
		
		$this->SetFont('helvetica', '', 9);
    if ($this->is_uppercase($calleRemitente) == 0) {
      if (strlen($calleRemitente) > 33) {
        $this->SetFont('helvetica', '', 8);	
      }  	
    }
    $posy += 4;
		$this->setY($posy);
		$this->setX(22);
		$this->MultiCell(80, 5 , $calleRemitente, $bordes, 'L');
				
		$this->SetFont('helvetica', 'b', 9);
		$posy += 4;
		$this->setY($posy);
		$this->setX(22);
		$this->MultiCell(80, 5 , "CP: " . $this->datos["CP_ORIG"], $bordes, 'L');
		
		$this->SetFont('helvetica', '', 9);
    if ($this->is_uppercase($this->datos["LOC_DEST"]) == 0) {
      if (strlen($this->datos["LOC_DEST"]) > 33) {
        $this->SetFont('helvetica', '', 8);	
      }  	
    }
		$posy += 4;
		$this->setY($posy);
		$this->setX(22);
		$this->MultiCell(80, 5 , $this->datos["LOC_DEST"], $bordes, 'L');
		
		$this->SetFont('helvetica', '', 9);
    $posy += 4;
		$this->setY($posy);
		$this->setX(22);
		$this->MultiCell(80, 5 , $this->datos["PROV_DEST"], $bordes, 'L');
		
		$posy += 7;
		$this->setY($posy);
		$this->lineaSep(0.3);
		
		//CODIGO DE BARRA DEL VENDEDOR//////////////////////////////////////////////////////
		$posy += 2;
		$this->SetFont('helvetica', 'b', 9);
		$this->setY($posy);
		$this->setX(25);
		$xres = 0.35;
		$this->MultiCell(80, 5 , "DEVOLVER AL REMITENTE DE FORMA DIRECTA", $bordes, 'L');
		
		$posy += 7;
		$this->setY($posy);
		$this->lineaSep(0.3);
		
		//TEXTO DE INSTRUCCIONES DEL PIE////////////////////////////////////////////////////////
		$posy += 1;
		$this->SetFont('helvetica', '', 7);
		$this->setY($posy);
		$this->setX(22);
		//$texto = "Importante: Se deja expresamente aclarado que MercadoLibre sólo se limita a la publicación de anuncios de sus usuarios y no es el propietario, no ha vendido y no será responsable por los artículos entregados y/o contenidos en esta paquete, ya que el vendedor es la persona identificada en esta etiqueta.";
		$texto = "ENVIO NO PAGADO PEGAR AQUI LABELS O ESTAMPILLA";
		if ( (isset($this->datos["INSTRUCCIONES_PIE_ROTULO"])) && ($this->datos["INSTRUCCIONES_PIE_ROTULO"] != "") ){
			$texto = $this->datos["INSTRUCCIONES_PIE_ROTULO"];
		}
		//$this->MultiCell(80, 22 , $texto, $bordes, 'C', false, 1, $this->getX(), $this->getY(), true, 0, false, false, 20, 'M');
    $this->writeHTMLCell(80, 22, $this->getX(), $this->getY(), $texto, $bordes, 1, 0, true, 'C', false);
		
	}
	public function lineaSep($lw = 0.7, $widthLinea = ""){
		if ($widthLinea == "") $widthLinea = $this->width_linea;
		$this->setY($this->getY());
		$this->setX(20);
		$this->SetLineWidth($lw);
		$this->Line($this->getX(), $this->getY(), $widthLinea, $this->getY());	
	}
  public function is_uppercase($string, $result = 0) {
  	$len = strlen($string) - 1;
  	for ($i = 0; $i <= $len; $i++) {
  		if (ctype_alpha($string{$i}) && ctype_upper($string{$i}) === false) {
  			$result = 1;
  		}
  	}
  	return $result;
  }
}
//END PDF CLASS//////////////////////////////////////////////////////////////////////////////////
class ImpresionRotulo extends Controller {

	/*
	@description Clase que imprime las piezas impuestas y no imp de una OT
	@parameters
		$estructPIEs: 	Es un array en el cual se especifican los datos de la OT, los paquetes y la cantidad de copias
						Ej: $estructPIEs[] = array("datos"=>$datos,"piezasimp"=>$piezasimp,"piezasnoimp"=>$piezasnoimp,"copias"=>2);
		$datos:			Es un hash en el cual se especifican datos como si la impresion es agrupada por nro de paginas, el titulo de la impresion etc.
						Ej: $datos = array("agrupado"=>true,"tituloimp"=>"OT_20160212");
	*/
    public function imprimirRotulo($estructPIEs = array(), $datos = array(), $pdf_folder = "pdffiles"){
		$salidaPagina = 'L'; //LANDSCAPE POR DEFECTO
		$pdf = new MYPDF_ROTULO($salidaPagina);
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
		
	        $estructPIEs[0]["copias"] = 1;
			
			//SETTERS
			$pdf->setDatos($estructPIEs[0]["datos"]); //Seteamos los datos de la OT

			//IMPRESION
			$pdf->startPageGroup(); //Iniciamos el grupo
			$pdf->AddPage($salidaPagina);
			$pdf->printDatos(); 				
	

		
		$cadenaOT = "";
		$cadenaOT = $estructPIEs[0]["datos"]["encaminamiento"];
		
		//$tit = "ImpresionRotulo" . date("dmYHis");
		$tit = "ImpresionRotulo_" . $cadenaOT . "_" . date("dmY") . "_" . date("His");
		if ( (isset($datos)) && (isset($datos["tituloimp"])) ) { 
			$tit = $datos["tituloimp"]; //TITULO DEL ARCHIVO
		}
		
		ob_start();
		$salida = "I";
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
			}else 	{
					$ruta = $pdf_folder . "/" . $tit . '.pdf';
					//$rutaweb = "/" . $pdf_folder . "/" . $tit . '.pdf';
					$pdf->Output($ruta, $salida);
					//echo $rutaweb;
			}
		} else 	{
				$pdf->Output($tit . '.pdf', $salida); //D LO FUERZA QUE DESCARGUE, PARAMETRO I LO MUESTRA EN EL BROWSER
				$this->out = ob_get_clean();
				}
	}
}
?>