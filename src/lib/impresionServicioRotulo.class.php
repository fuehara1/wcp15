<?php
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
use Illuminate\Support\Facades\DB;		

class MYPDF_ROTULO extends TCPDF {
  protected $header_array = array();
	protected $width_square = 86;
	protected $height_square = 166;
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
		$ruta_img = '../public/img/';
       	$this->Image($ruta_img . 'logohome3.png');
		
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
		
		$txtqr =  "|||" . $this->datos["DESTINOS"] . "|" . $cp . "|" . $this->datos["ENCAMINAMIENTO"];
		$this->write2DBarcode($txtqr, 'QRCODE,H', 23, $this->getY(), 20, 20, $style,    'N');
    //$this->write2DBarcode($txtqr, 'QRCODE,H', 3, $this->getY(), 20, 20, $style,    'N');
	
		//CAMPOS DE RECUADRO SUPERIOR DERECHA/////////////////////////////////////////////////////
		$posy += 0.5;
		$this->setY($posy);
		$this->setX(70);
    //$this->setX(27);
		$bordes = 1;
		$this->MultiCell(10, 12 , "", $bordes, 'C');
		
		$this->setY($posy + 4);
		$this->setX(69);//47
    	//$this->setX(27);
    	$this->SetFont('helvetica', 'b', 11);
		$this->MultiCell(12, 12 , strtoupper($this->datos["SUC_DEST"]), 0, 'C');
		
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
		$this->setX(37);
		$this->MultiCell(57, 4 , "PESO: ".$this->datos["PESO_PROD"]." KG", 0, 'C');
		
		// $this->SetFont('helvetica', '', 9);
		// $this->setY($posy);
		// $this->setX(45);
		// $this->MultiCell(62, 4 , $this->datos["PESO_PROD"], 0, 'C');
		
		// $this->SetFont('helvetica', '', 9);
		// $this->setY($posy);
		// $this->setX(52);
		// $this->MultiCell(62, 4 , " KG", 0, 'C');

    $valor = strtoupper($this->datos["modoEnvio"]);

    $ancho = 15;
    $alto = 15;
    $x = 89;  
    $y = $posy;
    if ($valor === "P") {
        $this->SetFillColor(0, 0, 0);
        $this->SetTextColor(255, 255, 255);
    } else {
        $this->SetFillColor(255, 255, 255);
        $this->SetTextColor(0, 0, 0);
    }
    $this->Rect($x, $y, $ancho, $alto, 'DF');
    $fontSize = 45;
    $this->SetFont('helvetica', 'B', $fontSize);
    $txtX = 90;
    $txtY = 46;

    $this->Text($txtX, $txtY, $valor);

    $this->SetFont('helvetica', 'b', 13);
    $this->setY($posy + 5);
    $this->setX(32);
    $this->MultiCell(80, 5 , $this->datos["ENCAMINAMIENTO"], 0, 'C');

    $this->SetTextColor(0,0,0);
		//REMITENTE/////////////////////////////////////////////////////////////////
		$bordes = 0;
		$posy += 10;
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
		if($this->datos['PISO_ORIG']!=''){
				$calleRemitente.=" ".$this->datos['PISO_ORIG'];
				if($this->datos['DPTO_ORIG']!=''){
				$calleRemitente.=":".$this->datos['DPTO_ORIG'];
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
    if ($this->is_uppercase($this->datos["LOC_ORIG"]) == 0) {
      if (strlen($this->datos["LOC_ORIG"]) > 33) {
        $this->SetFont('helvetica', '', 8);	
      }  	
    }
		$posy += 4;
		$this->setY($posy);
		$this->setX(22);
		$this->MultiCell(80, 5 , $this->datos["LOC_ORIG"], $bordes, 'L');
		
		$this->SetFont('helvetica', '', 9);
    $posy += 4;
		$this->setY($posy);
		$this->setX(22);
		$this->MultiCell(80, 5 , $this->datos["PROV_ORIG"], $bordes, 'L');


		//FIN REMITENTE//////////////////////////////////////////////////////








		











		$this->SetTextColor(0,0,0);
		$posy += 7;
		$this->setY($posy);
		$this->lineaSep(0.3);
		
		//CODIGO DE BARRA DEL TN////////////////////////////////////////////////////////////
		$posy += 2;
    $this->SetFont('helvetica', 'b', 9);

    $this->setY($posy);
    $this->setX(47);

    $tyt = "";
    if($this->datos['EsReembolso'] == 1){
      $tyt = $this->datos['TYT'];
    }else{
      $tyt = $this->datos['TYTROTULO'];
    }

    $barcodeWidth = 30;
    $barcodeHeight = 5;
    $barcodeY = $posy;
    $barcodeX = 47;
    $this->write1DBarcode(
        $tyt, 
        'C128',              
        $barcodeX,                  
        $barcodeY,               
        $barcodeWidth,                  
        $barcodeHeight,                  
        0.4,                 
        array(
            'position' => '', 
            'border' => false, 
            'align' => 'C', 
            'padding' => 0, 
            'fgcolor' => array(0,0,0), 
            'bgcolor' => false, 
            'text' => false,  
            'font' => 'helvetica', 
            'fontsize' => 8
        ),
        'N' 
    );

		
		$posy += $barcodeHeight + 2;
		$this->SetFont('helvetica', 'b', 9);
		$this->setY($posy);
		$this->setX($barcodeX - 25);
		$this->MultiCell(80, 5 , 'T&T '.$tyt, $bordes, 'C');
		
		$posy += 7;
		$this->setY($posy);
		$this->lineaSep(0.3);
		




















		//DESTINATARIO///////////////////////////////////////////////////////////////////
		$bordes = 0;
		$posy += 9; //9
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
		if($this->datos['PISO_DEST']!=''){
				$calleDestino.=" ".$this->datos['PISO_DEST'];
				if($this->datos['DPTO_DEST']!=''){
					$calleDestino.=":".$this->datos['DPTO_DEST'];
				}
			}
		
	}else{
		$calleDestino = $this->datos["SUC_DEST_DIRC"];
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
		
		if($this->datos['DESTINOS']!='ES'){
			$loc_dest=$this->datos["LOC_DEST"];
		}else{
			$loc_dest=$this->datos["SUC_DEST_NOR"];
		}
		
		$this->SetFont('helvetica', '', 9);
    if ($this->is_uppercase($loc_dest) == 0) {
      if (strlen($loc_dest) > 33) {
        $this->SetFont('helvetica', '', 8);	
      }  	
    }
		
		$posy += 8;
		$this->setY($posy);
		$this->setX(22);
		$this->MultiCell(80, 5 , $loc_dest, $bordes, 'L');
    
        $this->SetFont('helvetica', '', 9);
		$posy += 4;
		$this->setY($posy);
		$this->setX(22);
		$this->MultiCell(80, 5 , $this->datos["PROV_DEST"], $bordes, 'L');
		//if($this->datos['DESTINOS']!='ES'){
			$this->SetTextColor(21,38,99);
			$this->SetFont('helvetica', 'b', 15);
			$this->setY($posy-2);
			$this->setX(80);
			$this->MultiCell(80, 5 , "CP: " . $this->datos["CP_DEST"], $bordes, 'L');
		//}
		//$this->SetFillColor(255, 255, 255);





	//FIN DESTINATARIO////////////////////////////////////////////////////////////
















		
		$posy += 7;
		$this->setY($posy);
		$this->lineaSep(0.3);
		
		//CODIGO DE BARRA DEL VENDEDOR//////////////////////////////////////////////////////
		$posy += 2;
		$this->SetFont('helvetica', 'b', 9);
		$this->setY($posy);
		$this->setX(25);
		$xres = 0.35;
		$this->MultiCell(80, 5 , "", $bordes, 'L');
		
		$posy += 7;
		$this->setY($posy);
		$this->lineaSep(0.3);
		
		$this->setY($posy+3);
		$this->setX(21.5);
    //$this->setX(27);
		$this->SetLineStyle(array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 4, 'color' => array(192,192,192)));
		$bordes = 1;
		$this->MultiCell(83, 30 , "", $bordes, 'C');
		//TEXTO DE INSTRUCCIONES DEL PIE////////////////////////////////////////////////////////
		$posy += 11;
		$this->SetTextColor(192,192,192);
		$this->SetFont('helvetica', 'B', 12);
		$this->setY($posy);
		$this->setX(40);
		$texto = "ENVIO NO PAGADO";
		$this->MultiCell(80, 22 , $texto, 0, 'L');
		
		$posy += 8;
		$this->SetFont('helvetica', 'B', 12);
		$this->setY($posy);
		$this->setX(23);
		$texto = "PEGAR AQUI LABELS O ESTAMPILLA";
		$this->MultiCell(95, 22 , $texto, 0, 'L');
		//$texto = "Importante: Se deja expresamente aclarado que MercadoLibre s�lo se limita a la publicaci�n de anuncios de sus usuarios y no es el propietario, no ha vendido y no ser� responsable por los art�culos entregados y/o contenidos en esta paquete, ya que el vendedor es la persona identificada en esta etiqueta.";
		
		//$this->MultiCell(80, 22 , $texto, $bordes, 'C', false, 1, $this->getX(), $this->getY(), true, 0, false, false, 20, 'M');
    //$this->writeHTMLCell(80, 22, $this->getX(), $this->getY(), $texto, $bordes, 1, 0, true, 'C', false);
		
	}
	private function mc(
        float $x, float $y, float $w, string $txt,
        string $border='0', string $align='L',
        bool $fill=false, float $h=0, float $maxh=0, string $valign='T',
        bool $isHtml=false, float $ratio=1.0
    ): void {
        $this->setCellHeightRatio($ratio);
        $this->MultiCell(
            $w, $h ?: 0,           // ancho, alto (0 = auto)
            $txt,                  // texto
            $border,               // borde
            $align,                // alineación
            $fill,                 // relleno
            0,                     // ln
            $x, $y,               // X, Y
            true,                  // reseth
            0,                     // stretch
            $isHtml,               // isHTML
            true,                  // autopadding
            $maxh ?: 0,            // maxh
            $valign                // valign
        );
    }
	public function addREMPage(array $d, $pos = 'arriba'): void {
    $datos = $d[0]['datos'] ?? [];

        $get = function($key, $default=null) use ($datos) {
            return isset($datos[$key]) && $datos[$key] !== '' ? $datos[$key] : $default;
        };

        $m = 1.0;
		    $this->SetTextColor(0,0,0);
		    $this->SetLineStyle(array(
			  'width' => 0.5, 
			  'cap' => 'butt', 
			  'join' => 'miter', 
			  'dash' => 0, 
			  'color' => array(0,0,0)
		    ));

        $pageWidth  = $this->getPageWidth();
        $pageHeight = $this->getPageHeight();

        $contentWidth  = 130;
        $contentHeight = 80;

        $margin = 2;

        $fn = 'helvetica';

        if ($pos === 'arriba') {
            $x = 34; $y = 10;
            $this->SetFont($fn,'B',13);
            $this->text($x, $y,"Para pegar en el paquete");
            $this->StartTransform();
            $this->SetLineStyle([
                'width' => 0.3,
                'dash' => '2,2',
                'color' => [0,0,0] 
            ]);
            //vertical
            $this->Line($x+76, 18, $x+76, $y+180); 
            //horizontal
            $this->Line($x+76, $y+92, $x+228, $y+92);

            $this->SetLineStyle([
                'width' => 0.3,
                'dash' => 0,
                'color' => [0,0,0]
            ]);
            $x = 255; $y = 30;
            $this->Rotate(-90, $x,  $y);
            $this->SetFont($fn,'B',13);
            $this->text($x, $y,"Para pegar en el paquete");
            $this->StopTransform();
            
            $this->StartTransform();
            $x = 255; $y = 111;
            $this->Rotate(-90, $x,  $y);
            $this->SetFont($fn,'B',13);
            $this->text($x, $y,"Presentar en sucursal (no pegar)");
            $this->StopTransform();

            $offsetX = $margin + 110;
            $offsetY = 20;
            $this->StartTransform();
            $this->Translate($offsetX, $offsetY);
        } elseif($pos === 'abajocont') {
            $this->StartTransform();
            $offsetX = 175;
            $offsetY = 0;
            $this->Rotate(90, $offsetX,  $offsetY);
        }else{
          
            $offsetX = 0;
            $offsetY = $margin + $contentHeight;
            $this->StartTransform();
            $this->Translate($offsetX, $offsetY);
        }

        
        $this->SetDrawColor(0,0,0);
        $this->SetLineWidth(0.2);
        $this->Rect($m, $m, $contentWidth, $contentHeight, 'D');

		    $widthCampo  = 115;
        $x0 = 113; $y0 = 3; $pad = 1;
        $innerW = $widthCampo - 2*$pad;

        // Logo
        $this->Image(public_path("img/logohome2.jpg"), 8, 5, 22, 0, 'jpg');
		    $this->SetFont($fn,'B',10);
        $this->mc(62, 4, $innerW, "Referencia Envío Contra Reembolso");

        $x = 7; $y = 14;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"Recibí del destinatario,    por cuenta del remitente,   la cantidad de pesos_________________________________________");
        $this->SetFont($fn,'',4);
        $x = 29; $y = 14;
        $this->text($x,$y,"(1)");
        $x = 54; $y = 14;
        $this->text($x, $y,"(2)");
        $this->SetFont($fn,'',6);
        $x = 7; $y = 19;
        $this->text($x, $y," _____________________________________________________________ por pago del presente envío contra reembolso.");

		$this->SetFont($fn,'',6);
        $x = 7; $y = 25;
        $this->text($x, $y,"Lugar y fecha:");

        $this->SetFont($fn,'',6);
        $x =75; $y = 25;
        $this->text($x, $y,"C/R $ ______________");
        $x =83; $y = 25;

        $valor_prod = $get('VALOR_PROD');
        $this->SetFont($fn,'B',6);
        $this->text($x, $y, $valor_prod);

        $this->SetFont($fn,'',6);
        $x =99; $y = 25;
        $this->text($x, $y,"V.D. $ _______________");

        //
        $x = 8; $y = 29;
		$colWidth = 29;
		$height = 8;

		// 1. CPA OF. ORIGEN:
		$this->SetFont($fn,'',6);
		$this->SetLineWidth(0.2);
		$this->MultiCell($colWidth, $height, '', 'TB', 'L', false, 0, $x, $y, true, 0, false, true, $height, 'T');
		$this->SetXY($x + 1, $y + 1);
		// $this->Cell($colWidth, 5, "CPA OF. ORIGEN:", 0, 0, 'L');
		$this->SetLineWidth(0.6);
		$this->Line($x, $y, $x + $colWidth, $y);
		$this->SetLineWidth(0.7);
		$this->Line($x, $y + $height, $x + $colWidth, $y + $height);

		// 2. N° DEL ENVÍO:
		$x2 = $x + $colWidth;
		$this->SetFont($fn,'',6);
		$this->SetLineWidth(0.2);
		$this->MultiCell($colWidth, $height, '', 'LTB', 'L', false, 0, $x2, $y, true, 0, false, true, $height, 'T');
		$this->SetXY($x2 + 1, $y + 1);
		$this->Cell($colWidth, 5, "N° DEL ENVÍO:", 0, 0, 'L');

		$this->SetLineWidth(0.6);
		$this->Line($x2, $y, $x2 + $colWidth, $y);
		$this->SetLineWidth(0.7);
		$this->Line($x2, $y + $height, $x2 + $colWidth, $y + $height);

		// 3. CPA OF. DESTINO:
		$x3 = $x2 + $colWidth;
		$this->SetFont($fn,'',6);
		$this->SetLineWidth(0.2);
		$this->MultiCell($colWidth, $height, '', 'LTB', 'L', false, 0, $x3, $y, true, 0, false, true, $height, 'T');
		$this->SetXY($x3 + 1, $y + 1);
		$this->Cell($colWidth, 5, "CPA OF. DESTINO:", 0, 0, 'L');
		$this->SetLineWidth(0.6);
		$this->Line($x3, $y, $x3 + $colWidth, $y);
		$this->SetLineWidth(0.7);
		$this->Line($x3, $y + $height, $x3 + $colWidth, $y + $height);

		// 4. N° DE ORDEN EN DESTINO:
		$x4 = $x3 + $colWidth;
		$this->SetFont($fn,'',6);
		$this->SetLineWidth(0.2);
		$this->MultiCell($colWidth, $height, '', 'LTB', 'L', false, 0, $x4, $y, true, 0, false, true, $height, 'T');
		$this->SetXY($x4 + 1, $y + 1);
		$this->Cell($colWidth, 5, "N° DE ORDEN EN DESTINO:", 0, 0, 'L');
		$this->SetLineWidth(0.6);
		$this->Line($x4, $y, $x4 + $colWidth, $y);
		$this->SetLineWidth(0.7);
		$this->Line($x4, $y + $height, $x4 + $colWidth, $y + $height);


        $x =7; $y = 31.8;
        $this->SetFont($fn,'',6);
        $this->text($x, $y, 'CPA OF. ORIGEN:');

        $x =42; $y = 34;
        $tyt = $get('TYT');
        $this->SetFont($fn,'B',6);
        $this->text($x, $y, $tyt);
        // $x =8; $y = 61;
        // $suc_orig = $get('suc_orig');
        // $suc_orig_nombre = $get('suc_orig_nombre');
        // $suc_orig_calle = $get('suc_orig_calle');
        // $SucOrig = "{$suc_orig} {$suc_orig_nombre} {$suc_orig_calle}";
        // $this->SetFont($fn,'B',11);
        // $this->text($x, $y, $SucOrig);

        $x =7; $y = 38;
        $this->SetFont($fn,'',5);
        $this->text($x, $y,"(1)");
        $x =10; $y = 38;
        $this->SetFont($fn,'B',6);
        $this->text($x, $y,"DESTINATARIO -");
        $x =28; $y = 38;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"Nombre/s y apellido/s:");

        $x =50; $y = 38;
        $noap_dest = $get('NOAP_DEST');
        $this->SetFont($fn,'B',6);
        $this->text($x, $y, $noap_dest);

        $x =8; $y = 39;
        $this->SetLineWidth(0.3);
        $this->Line($x, $y + 2, 124, $y + 2);
        
        $x =7; $y = 42;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"Domicilio:");

        $x =17; $y = 42;
        if($this->datos['DESTINOS']!='ES'){
          $DomicilioDest = implode(' ', array_filter([
            $get('CALL_DEST'),
            $get('ALT_DEST'),
            $get('PISO_DEST'),
            $get('DPTO_DEST'),
            $get('LOC_DEST'),
            $get('PROV_DEST'),
            $get('CP_DEST'),
			      $get('OBS_DEST')
        ]));
        }else{
          $DomicilioDest = implode(' ', array_filter([
            $this->datos["SUC_DEST_DIRC"],
            $get('CALL_DEST'),
            $get('ALT_DEST'),
            $get('PISO_DEST'),
            $get('DPTO_DEST'),
            $get('LOC_DEST'),
            $get('PROV_DEST'),
            $get('CP_DEST'),
			      $get('OBS_DEST')
        ]));
        }
        $this->SetFont($fn,'B',6);
        $this->text($x, $y, $DomicilioDest);

        $x =8; $y = 43;
        $this->SetLineWidth(0.7);
        $this->Line($x, $y + 2, 124, $y + 2);

        $x =7; $y = 46;
        $this->SetFont($fn,'',5);
        $this->text($x, $y,"(2)");
        $x =10; $y = 46;
        $this->SetFont($fn,'B',6);
        $this->text($x, $y,"REMITENTE -");
        $x =25; $y = 46;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"Nombre/s y apellido/s:");

        $x =47; $y = 46;
        $noap_orig = $get('RAZON_SOC_ORIGEN');
        $this->SetFont($fn,'B',6);
        $this->text($x, $y, $noap_orig);

        $x =8; $y = 47;
        $this->SetLineWidth(0.3);
        $this->Line($x, $y + 2, 124, $y + 2);
        
        $x =7; $y = 50;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"Domicilio:");

        $x =17; $y = 50;
        $DomicilioOrig = implode(' ', array_filter([
            $get('CALL_ORIG'),
            $get('ALT_ORIG'),
            $get('PISO_ORIG'),
            $get('DPTO_ORIG'),
            $get('LOC_ORIG'),
            $get('PROV_ORIG'),
            $get('CP_ORIG')
        ]));
        $this->SetFont($fn,'B',6);
        $this->text($x, $y, $DomicilioOrig);

        $x =8; $y = 51;
        $this->SetLineWidth(0.3);
        $this->Line($x, $y + 2, 124, $y + 2);


        // $x =8; $y = 107;
        // $this->SetFont($fn,'',11);
        // $this->text($x, $y,"TIPO Y N° DE DOCUMENTO O CUIT:");

        $xLabel = 7; 
        $yLabel = 54;
        $this->SetFont($fn, '', 6);
        $this->Text($xLabel, $yLabel, "TIPO Y N° DE DOCUMENTO O CUIT:");

        $x =8; $y = 49;
        $this->SetFont($fn,'',6);
        $this->MultiCell(
                55,
                12.3,       
                '',
                'B',
                'L',
                false,
                0,
                $x,
                $y,
                true,
                0,
                false,
                true,
                $height,
                'T'
            );

        $cellX = 1;
        $cellY = 57;
        $cellWidth = 55;

        $tipo_dni_orig = $get('TIPO_DNI_ORIG');
        $dni_orig = $get('DNI_ORIG');
        $DocTipo = "{$tipo_dni_orig} {$dni_orig}";

        $textWidth = $this->GetStringWidth($DocTipo);

        $xCentrado = $cellX + (($cellWidth - $textWidth) / 2);

        $this->SetFont($fn, 'B', 6);
        $this->Text($xCentrado, $cellY, $DocTipo);   

        $widthCampo  = 61;
        $hTitulo     = 8.3;
        $x0 = 63; 
        $y0 = 53;

        $pad = 1;
        $innerW = $widthCampo - 2 * $pad;

        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'LB',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );
        $x =64; $y = 54;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"POSICIÓN FISCAL ANTE EL IVA:");

        $iva_orig = $get('IVA_ORIG');
        $opciones = [
            'CF'  => ['x' => 65, 'y' => 57],
            'EXE' => ['x' => 74, 'y' => 57],
            'NR'  => ['x' => 85, 'y' => 57],
            'RI'  => ['x' => 95, 'y' => 57],
            'RM'  => ['x' => 104, 'y' => 57],
            'SNC' => ['x' => 114, 'y' => 57],
        ];
       foreach ($opciones as $codigo => $coords) {
        $this->Rect($coords['x'], $coords['y'], 3.5, 3.5);

        $this->SetFont($fn,'',6);
        $this->Text($coords['x'] + 4, $coords['y'] + 0.3, $codigo);

        if ($iva_orig && stripos($iva_orig, $codigo) !== false) {
                $cx = $coords['x'] + 0.1;
                $cy = $coords['y'] + 0.5;
                $this->SetFont($fn,'B',7);
                $this->Text($cx, $cy, 'X'); 
            }
        }

        $xLabel = 7; 
        $yLabel = 63;
        $this->SetFont($fn, 'B', 6);
        $this->Text($xLabel, $yLabel, "CORREO ELECTRÓNICO:");

        $x =34; $y = 63;
        $email_origen = $get('EMAIL_ORIGEN');
        $this->SetFont($fn,'B',6);
        $this->text($x, $y, $email_origen); 

        $lineOffset = 3;
        $this->Line(8, 63 + $lineOffset, $cellX + 124, 63 + $lineOffset);
        $x =7; $y = 67;
        $this->SetFont($fn,'B',6);
        $this->text($x, $y,"OFICINA DE LIQUIDACIÓN DEL GIRO:");

        $x =8; $y = 68;
        $this->SetLineWidth(0.7);
        $this->Line($x, $y + 2, 124, $y + 2);

        $this->SetLineWidth(0.3);
        $widthCampo  = 48;
        $hTitulo     = 5.5;
        $x0 = 8; 
        $y0 = 70;

        $pad = 1;
        $innerW = $widthCampo - 2 * $pad;

        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'RB',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );

        $widthCampo  = 48;
        $hTitulo     = 5.5;
        $x0 = 8; 
        $y0 = 75.5;

        $pad = 1;
        $innerW = $widthCampo - 2 * $pad;

        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'R',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );

        $widthCampo  = 5;
        $hTitulo     = 11;
        $x0 = 69; 
        $y0 = 70;

        $pad = 1;
        $innerW = $widthCampo - 2 * $pad;

        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'R',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );

        $widthCampo  = 5;
        $hTitulo     = 11;
        $x0 = 94; 
        $y0 = 70;

        $pad = 1;
        $innerW = $widthCampo - 2 * $pad;

        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'R',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );

        $x =7; $y = 72;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"FECHA DE ENTREGA:");

        $x =7; $y = 77;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"FECHA DE LIQUIDACIÓN:");

        $x = 60; $y = 71;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"GIRO N°:");

        $x = 75; $y = 71;
        $this->SetFont($fn,'',5);
        $this->text($x, $y,"SELLO OFICINA DESTINO:");

        $x = 99; $y = 71;
        $this->SetFont($fn,'',5);
        $this->text($x, $y,"SELLO OFICINA IMPOSICIÓN:");

		    $x = 129; $y = 66;
        $this->SetFont($fn,'',6);
        $this->StartTransform();
        $this->Rotate(-90, $x, $y);
        $this->text($x, $y,"0112-01222");
        $this->StopTransform();
    }

    public function addContPage($pos = 'arriba'){
        $datos = $d[0]['datos'] ?? [];

        $get = function($key, $default=null) use ($datos) {
            return isset($datos[$key]) && $datos[$key] !== '' ? $datos[$key] : $default;
        };

        // $this->AddPage('L');

        $m = 1.0;
        $this->SetTextColor(0,0,0);
        $this->SetLineStyle(array(
            'width' => 0.5, 
            'cap' => 'butt', 
            'join' => 'miter', 
            'dash' => 0, 
            'color' => array(0,0,0)
          ));

        $pageWidth  = $this->getPageWidth();
        $pageHeight = $this->getPageHeight();

        $contentWidth  = 185;
        $fn = 'helvetica';
         if ($pos === 'arriba') {
            $x = 34; $y = 10;
            $this->SetFont($fn,'B',13);
            $this->text($x, $y,"Para pegar en el paquete");

            $this->StartTransform();
            $this->SetLineStyle([
                'width' => 0.3,
                'dash' => '2,2',
                'color' => [0,0,0] 
            ]);
            //vertical
            $this->Line($x+80, 20, $x+80, $y+185); 

            $this->SetLineStyle([
                'width' => 0.3,
                'dash' => 0,
                'color' => [0,0,0]
            ]);

            $this->StartTransform();
            $x = 260; $y = 145;
            $this->Rotate(90, $x,  $y);
            $this->SetFont($fn,'B',13);
            $this->text($x, $y,"Presentar en sucursal (no pegar)");
            $this->StopTransform();

            $offsetX = 160;
            $offsetY = 38;

            $this->StartTransform();
            $this->Rotate(90, $offsetX, $offsetY);
        } elseif($pos === 'abajocont') {
            $this->StartTransform();
            $x = 20; $y = 145;
            $this->Rotate(90, $x,  $y);
            $this->SetFont($fn,'B',13);
            $this->text($x, $y,"Presentar en sucursal la hoja completa (no pegar)");
            $this->StopTransform();
            $offsetX = 115;
            $offsetY = 82;
            $this->StartTransform();
            $this->Rotate(90, $offsetX, $offsetY);
        }

        
        $this->SetDrawColor(0,0,0);
        $this->SetLineWidth(0.2);
        $this->Rect($m, $m, 185, 125, 'L');

        
        
        $this->Image(public_path("img/logohome2.jpg"), 4, 6, 35, 0, 'jpg');

        $widthCampo  = 115;
        $x = 62.5; $y = 4; $pad = 1;
        $innerW = $widthCampo - 2*$pad;
        $this->SetFont($fn,'B',13);
        $this->mc($x, $y, $innerW, "DECLARACIÓN DE CONTENIDO");

        $x = 62.5; 
        $y = 12;
        $this->SetFont($fn,'',7);
        $this->text($x, $y,"TIPO DE");

        $x = 62.5; 
        $y = 15;
        $this->text($x, $y,"ENVÍO:");

        $x = 75; 
        $y = 12;
        $tamaño = 5;
        $this->Rect($x, $y, $tamaño, $tamaño);

        $x = 80; 
        $y = 13;
        $this->SetFont($fn,'B',7);
        $this->text($x, $y,"CAJAS / ENCOMIENDAS");

        $x = 114; 
        $y = 12;
        $tamaño = 5;
        $this->Rect($x, $y, $tamaño, $tamaño);

        $x = 120; 
        $y = 13;
        $this->SetFont($fn,'B',7);
        $this->text($x, $y,"SOBRES");

        $x = 4; 
        $y = 25;
        $this->SetFont($fn,'',8);
        $this->text($x, $y,"N° del/los envío/s: ________________________________________________________________________________________________");

        $x = 4; 
        $y = 33;
        $this->SetFont($fn,'',8);
        $this->text($x, $y,"Remitente / Impositor: _____________________________________________________________");

        $x = 130; 
        $y = 33;
        $this->SetFont($fn,'',8);
        $this->text($x, $y,"DNI: ___________________________");

        $x = 4; 
        $y = 39;
        $this->SetFont($fn,'',8.5);
        $this->text($x, $y,"En mi carácter de Remitente/Impositor, declaro que el/los envío/s aquí consignado/s no contiene/n objetos inflamables, explosivos,");

        $x = 4; 
        $y = 43;
        $this->SetFont($fn,'',8.5);
        $this->text($x, $y,"corrosivos, muestra biológica o sustancia infecciosa ni ninguna otra cuyo uso, tenencia o circulación esté prohibida o pudiere poner");

        $x = 4; 
        $y = 47;
        $this->SetFont($fn,'',8.5);
        $this->text($x, $y,"en peligro la salud de los empleados o los bienes de Correo Oficial de la República Argentina S.A. o de terceras personas.");

        $x = 4.9; $y = 52;
        $colWidth = 80;
        $height = 52;
        $this->SetLineWidth(0.1);
        $this->MultiCell($colWidth, $height, '', 'TBLR', 'L', false, 0, $x, $y, true, 0, false, true, $height, 'T');
        $this->SetXY($x + 1, $y + 1);
        $this->SetFont($fn,'B',8);
        $this->Cell($colWidth, 5, "CONTENIDO", 0, 0, 'L');

        $x = 6; $y = 62;
        $this->SetFont($fn,'',7.5);
        $this->text($x, $y,"En mi carácter de Remitente/Impositor, declaro que el contenido");

        $x = 6; $y = 65;
        $this->SetFont($fn,'',7.5);
        $this->text($x, $y,"del/los envío/s indicados es el aquí expresado:");

        $x = 6; $y = 70;
        $this->SetFont($fn,'',7);
        $this->text($x, $y,"DESCRIPCIÓN:");

        $x = 6; $y = 74;
        $colWidth = 77.8;
        $height = 6;
        $this->SetLineWidth(0.1);
        $this->MultiCell($colWidth, $height, '', 'TBLR', 'L', false, 0, $x, $y, true, 0, false, true, $height, 'T');

        $y += $height;
        $this->MultiCell($colWidth, $height, '', 'BLR', 'L', false, 0, $x, $y, true, 0, false, true, $height, 'T');

        $y += $height;
        $this->MultiCell($colWidth, $height, '', 'BLR', 'L', false, 0, $x, $y, true, 0, false, true, $height, 'T');

        $y += $height;
        $this->MultiCell($colWidth, $height, '', 'BLR', 'L', false, 0, $x, $y, true, 0, false, true, $height, 'T');

        $x = 87; $y = 52;
        $colWidth = 45;
        $height = 52;
        $this->SetLineWidth(0.1);
        $this->MultiCell($colWidth, $height, '', 'TBLR', 'L', false, 0, $x, $y, true, 0, false, true, $height, 'T');
        $this->SetXY($x + 1, $y + 1);
        $this->SetFont($fn,'B',8);
		
        $x = 89; $y = 54;
        $this->text($x, $y,"ENVÍO CON VALOR");
        $x = 89; $y = 58;
        $this->text($x, $y,"DECLARADO");

        $x = 89; $y = 64;
        $this->SetFont($fn,'B',7);
        $this->text($x, $y,"VALOR EN $:");

        $x = 89; $y =67;
        $colWidth = 41;
        $height = 6.5;
        $this->SetLineWidth(0.1);
        $this->MultiCell($colWidth, $height, '', 'TBLR', 'L', false, 0, $x, $y, true, 0, false, true, $height, 'T');

        // Celda 2
        $y += $height;
        $this->MultiCell($colWidth, $height, '', 'BLR', 'L', false, 0, $x, $y, true, 0, false, true, $height, 'T');

        // Celda 3
        $y += $height;
        $this->MultiCell($colWidth, $height, '', 'BLR', 'L', false, 0, $x, $y, true, 0, false, true, $height, 'T');

        // Celda 4
        $y += $height;
        $this->MultiCell($colWidth, $height, '', 'BLR', 'L', false, 0, $x, $y, true, 0, false, true, $height, 'T');

        // Celda 5
        $this->SetFont($fn,'',7);
        $y += $height;
        $this->MultiCell($colWidth, $height, 'TOTAL:', 'BLR', 'L', false, 0, $x, $y, true, 0, false, true, $height, 'T');


        $x = 134; $y = 52;
        $colWidth = 45;
        $height = 52;
        $this->SetLineWidth(0.1);
        $this->MultiCell($colWidth, $height, '', 'TBLR', 'L', false, 0, $x, $y, true, 0, false, true, $height, 'T');
        $this->SetXY($x + 1, $y + 1);
        $this->SetFont($fn,'B',9);

        $x = 136; $y = 54;
        $this->text($x, $y,"ENVÍO SIN VALORES");
        $this->SetFont($fn,'',8);
        $x = 136; $y = 59;
        $this->text($x, $y, "Declaro asi mismo que");
        $y += 3.8;
        $this->text($x, $y, "el/los envíos no contie-");
        $y += 3.8;
        $this->text($x, $y, "nen joyas, dinero ni");
        $y += 3.8;
        $this->text($x, $y, "valores, por lo que no");
        $y += 3.8;
        $this->text($x, $y, "realizo la declaración de");
        $y += 3.8;
        $this->text($x, $y, "valor. Correo Oficial de");
        $y += 3.8;
        $this->text($x, $y, "la República Argentina");
        $y += 3.8;
        $this->text($x, $y, "S.A. desconoce el conte-");
        $y += 3.8;
        $this->text($x, $y, "nido del/los envío/s, por");
        $y += 3.8;
        $this->text($x, $y, "lo que el mismo resulta");
        $y += 3.8;
        $this->text($x, $y, "de mi exclusiva respon-");
        $y += 3.8;
        $this->text($x, $y, "sabilidad.");


        $this->SetFont($fn,'B',8);
        $x = 4; $y = 105;
        $this->text($x, $y,"NOTA:");

        $this->SetFont($fn,'',7.9);
        $x = 15; $y = 105;
        $this->text($x, $y,'Tachar el cuadro de valores que no corresponda consignar (si se declaran valores, tachar el cuadro "Envío sin valores", y viceversa).');

        $this->SetFont($fn,'',7.9);
        $x = 15; $y = 108;
        $this->text($x, $y,'El cuadro de descripción del contenido debe completarse en todos los casos.');

        $this->SetFont($fn,'',8);
        $x = 4; $y = 118;
        $this->text($x, $y,'______________________________');

        $this->SetFont($fn,'',8);
        $x = 8; $y = 121;
        $this->text($x, $y,'Firma del Remitente/Impositor');

        $this->SetFont($fn,'',8);
        $x = 57; $y = 118;
        $this->text($x, $y,'______________________________________________');

        $this->SetFont($fn,'',8);
        $x = 57; $y = 121;
        $this->text($x, $y,'VERIFICÓ IDENTIDAD (Firma del empleado y aclaración)');

        $this->SetFont($fn,'',8);
        $x = 136; $y = 121;
        $this->text($x, $y,'Sello de la Oficina - Lugar y fecha');
        $this->StopTransform();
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
class ImpresionRotulo {

	/*
	@description Clase que imprime las piezas impuestas y no imp de una OT
	@parameters
		$estructPIEs: 	Es un array en el cual se especifican los datos de la OT, los paquetes y la cantidad de copias
						Ej: $estructPIEs[] = array("datos"=>$datos,"piezasimp"=>$piezasimp,"piezasnoimp"=>$piezasnoimp,"copias"=>2);
		$datos:			Es un hash en el cual se especifican datos como si la impresion es agrupada por nro de paginas, el titulo de la impresion etc.
						Ej: $datos = array("agrupado"=>true,"tituloimp"=>"OT_20160212");
	*/
    public function imprimirRotulo($estructPIEs = array(), $datos = array(), $pdf_folder = "public/pdffiles"){
    	// dd($estructPIEs, $datos);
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
			$pdf->printDatos();	//aca se coloca lo que tiene el QR
      $copias = 2;
      if ($estructPIEs[0]["datos"]["EsReembolso"] == 1) {
          $pdf->addREMPage($estructPIEs, 'arriba');
          $pdf->addREMPage($estructPIEs, 'abajo');
          $pdf->AddPage($salidaPagina);
          $pdf->addContPage('abajocont');
          $pdf->addREMPage($estructPIEs, 'abajocont');
      }else{
          $pdf->addContPage('arriba');
      }

			
	
				//aca termina de armar el pdf
		$cadenaOT = "";
		$cadenaOT = $estructPIEs[0]["datos"]["ENCAMINAMIENTO"];
		
		//$tit = "ImpresionRotulo" . date("dmYHis");
		$tit = "ImpresionRotulo_" . $cadenaOT . "_" . date("dmY") . "_" . date("His");
		
		ob_start();
		$salida = "F";
		if ( (isset($datos)) && (isset($datos["salida"])) ) { 
			$salida = $datos["salida"]; 
		}
		if ($salida == "F"){
					$ruta = "../".$pdf_folder . "/" . $tit . '.pdf';
					//$rutaweb = "/" . $pdf_folder . "/" . $tit . '.pdf';
					$pdf->Output($ruta, $salida);
					return $tit;
		} else 	{
				$pdf->Output($tit . '.pdf', $salida); //D LO FUERZA QUE DESCARGUE, PARAMETRO I LO MUESTRA EN EL BROWSER
				$this->out = ob_get_clean();
				}
	}
}
?>