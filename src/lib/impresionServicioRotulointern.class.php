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

class MYPDF_ROTULO extends TCPDF{
    protected $header_array = array();
	protected $width_square = 86;
	protected $height_square = 166;
	protected $width_linea = 106;
	protected $groupPages = true;
	protected $datos = array();
    protected $detalles = array();
	protected $CRON_IMP_MASIVA_ROTULO = "N"; //VARIABLE PARA IMPRESION MASIVA POR TERMINAL (S EN MODO TERMINAL/CRON)
	
	//SETTER, GETTERS
    public function setHeaderArray($ha = array()) {
        $this->header_array = $ha;
    }
    public function setDatos($datos) {
        $this->datos = $datos;
    }
    public function setDetalles($detalles) {
        $this->detalles = $detalles;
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
	
	public function getDatos(){ return $this->datos; }
    public function getDetalles() {
        return $this->detalles ?? [];
    }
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
		
		// $txtqr =  "|||" . $this->datos["DESTINOS"] . "|" . $cp . "|" . $this->datos["ENCAMINAMIENTO"];
		// $this->write2DBarcode($txtqr, 'QRCODE,H', 23, $this->getY(), 20, 20, $style,    'N');
    //$this->write2DBarcode($txtqr, 'QRCODE,H', 3, $this->getY(), 20, 20, $style,    'N');
	
		//CAMPOS DE RECUADRO SUPERIOR DERECHA/////////////////////////////////////////////////////
	// 	$posy += 0.5;
	// 	$this->setY($posy);
	// 	$this->setX(70);
    // //$this->setX(27);
	// 	$bordes = 1;
	// 	$this->MultiCell(10, 12 , "", $bordes, 'C');
		
	// 	$this->setY($posy + 4);
	// 	$this->setX(69);//47
    // 	//$this->setX(27);
    // 	$this->SetFont('helvetica', 'b', 11);
	// 	$this->MultiCell(12, 12 , strtoupper($this->datos["SUC_DEST"]), 0, 'C');
		
	// 	$this->SetFont('helvetica', '', 10);		
	// 	$this->setY($posy);
	// 	$this->setX(85);
	// 	$this->MultiCell(19, 12 , "", $bordes, 'C');
		
	// 	$this->setY($posy + 4);
	// 	$this->setX(85.5);
	// 	$this->MultiCell(14, 10 , $this->datos["TIPOENTREGA"], 0, 'L');
		
	// 	$this->SetFont('helvetica', 'b', 14);//10
	// 	$this->setY($posy + 3);
	// 	$this->setX(95.5);
	// 	$this->MultiCell(9, 10 , $this->datos["DESTINOS"], 0, 'L');
		
		$posy += 14;
		
		/*$this->setY($posy);
		$this->setX(47);
		$this->MultiCell(57, 4 , "", $bordes, 'C');*/
		
		$this->SetFont('helvetica', '', 9);
		$this->setY($posy);
		$this->setX(37);
		$this->MultiCell(57, 4 , "PESO: ", 0, 'C');
		
		$this->SetFont('helvetica', '', 9);
		$this->setY($posy);
		$this->setX(45);
		$this->MultiCell(62, 4 , $this->datos["PESO_PROD"], 0, 'C');
		
		$this->SetFont('helvetica', '', 9);
		$this->setY($posy);
		$this->setX(52);
		$this->MultiCell(62, 4 , " KG", 0, 'C');

    // $valor = strtoupper($this->datos["modoEnvio"]);

    // $ancho = 15;
    // $alto = 15;
    // $x = 89;  
    // $y = $posy;
    // if ($valor === "P") {
    //     $this->SetFillColor(0, 0, 0);
    //     $this->SetTextColor(255, 255, 255);
    // } else {
    //     $this->SetFillColor(255, 255, 255);
    //     $this->SetTextColor(0, 0, 0);
    // }
    // $this->Rect($x, $y, $ancho, $alto, 'DF');
    // $fontSize = 45;
    // $this->SetFont('helvetica', 'B', $fontSize);
    // $txtX = 90;
    // $txtY = 46;

    // $this->Text($txtX, $txtY, $valor);

    // $this->SetFont('helvetica', 'b', 13);
    // $this->setY($posy + 5);
    // $this->setX(32);
    // $this->MultiCell(80, 5 , $this->datos["ENCAMINAMIENTO"], 0, 'C');

    $this->SetTextColor(0,0,0);
		//REMITENTE/////////////////////////////////////////////////////////////////
		$bordes = 0;
		$posy += 10;
		$this->SetFont('helvetica', 'b', 9);
		$this->setY($posy);
		$this->setX(22);
		$this->MultiCell(80, 5 , "REMITENTE", $bordes, 'L');
				
		$this->SetFont('helvetica', '', 9);
    if ($this->is_uppercase($this->datos["NOM_APE_ORIG"]) == 0) {
      if (strlen($this->datos["NOM_APE_ORIG"]) > 33) {
        $this->SetFont('helvetica', '', 8);	
      }  	
    }
		$bordes = 0;
		$posy += 4;
		$this->setY($posy);
		$this->setX(22);
		$this->MultiCell(80, 5 , $this->datos["NOM_APE_ORIG"], $bordes, 'L');
		
	// 	$calleRemitente = $this->datos["CALL_ORIG"]." ".$this->datos["ALT_ORIG"];
	// 	if($this->datos['PISO_ORIG']!=''){
	// 			$calleRemitente.=" ".$this->datos['PISO_ORIG'];
	// 			if($this->datos['DPTO_ORIG']!=''){
	// 			$calleRemitente.=":".$this->datos['DPTO_ORIG'];
	// 		}
	// 	}
		
		
	// 	$this->SetFont('helvetica', '', 9);
    // if ($this->is_uppercase($calleRemitente) == 0) {
    //   if (strlen($calleRemitente) > 33) {
    //     $this->SetFont('helvetica', '', 8);	
    //   }  	
    // }
    $posy += 4;
		$this->setY($posy);
		$this->setX(22);
		$this->MultiCell(80, 5 , $this->datos["DIRECCION_ORIG"], $bordes, 'L');
				
		$this->SetFont('helvetica', 'b', 9);
		$posy += 4;
		$this->setY($posy);
		$this->setX(22);
		$this->MultiCell(80, 5 , "CP: " . $this->datos["CP_ORIG"], $bordes, 'L');
		
	// 	$this->SetFont('helvetica', '', 9);
    // if ($this->is_uppercase($this->datos["LOC_ORIG"]) == 0) {
    //   if (strlen($this->datos["LOC_ORIG"]) > 33) {
    //     $this->SetFont('helvetica', '', 8);	
    //   }  	
    // }
		$posy += 4;
		$this->setY($posy);
		$this->setX(22);
		$this->MultiCell(80, 5 , $this->datos["PROV_ORIG"], $bordes, 'L');
		
	// 	$this->SetFont('helvetica', '', 9);
    // $posy += 4;
	// 	$this->setY($posy);
	// 	$this->setX(22);
	// 	$this->MultiCell(80, 5 , $this->datos["PROV_ORIG"], $bordes, 'L');


		//FIN REMITENTE//////////////////////////////////////////////////////

		$this->SetTextColor(0,0,0);
		$posy += 7;
		$this->setY($posy);
		$this->lineaSep(0.3);
		
		//CODIGO DE BARRA DEL TN////////////////////////////////////////////////////////////
	// 	$posy += 2;
    // $this->SetFont('helvetica', 'b', 9);

    // $this->setY($posy);
    // $this->setX(47);

    // $tyt = "";
    // if($this->datos['EsReembolso'] == 1){
    //   $tyt = $this->datos['TYT'];
    // }else{
    //   $tyt = $this->datos['TYTROTULO'];
    // }

    // $barcodeWidth = 30;
    // $barcodeHeight = 5;
    // $barcodeY = $posy;
    // $barcodeX = 47;
    // $this->write1DBarcode(
    //     $tyt, 
    //     'C128',              
    //     $barcodeX,                  
    //     $barcodeY,               
    //     $barcodeWidth,                  
    //     $barcodeHeight,                  
    //     0.4,                 
    //     array(
    //         'position' => '', 
    //         'border' => false, 
    //         'align' => 'C', 
    //         'padding' => 0, 
    //         'fgcolor' => array(0,0,0), 
    //         'bgcolor' => false, 
    //         'text' => false,  
    //         'font' => 'helvetica', 
    //         'fontsize' => 8
    //     ),
    //     'N' 
    // );

		
	// 	$posy += $barcodeHeight + 2;
	// 	$this->SetFont('helvetica', 'b', 9);
	// 	$this->setY($posy);
	// 	$this->setX($barcodeX - 25);
	// 	$this->MultiCell(80, 5 , 'T&T '.$tyt, $bordes, 'C');
		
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
		
    // $this->SetFont('helvetica', '', 9);
    // if ($this->is_uppercase($this->datos["OBS_DEST"]) == 0) {
    //   if (strlen($this->datos["OBS_DEST"]) > 33) {
    //     $this->SetFont('helvetica', '', 8);	
    //   }	
    // }
	// 	$posy += 4;
	// 	$this->setY($posy);
	// 	$this->setX(22);
	// 	$this->MultiCell(80, 5 , $this->datos["OBS_DEST"], $bordes, 'L');
		
	// 	if($this->datos['DESTINOS']!='ES'){
	// 		$loc_dest=$this->datos["LOC_DEST"];
	// 	}else{
	// 		$loc_dest=$this->datos["SUC_DEST_NOR"];
	// 	}
		
	// 	$this->SetFont('helvetica', '', 9);
    // if ($this->is_uppercase($loc_dest) == 0) {
    //   if (strlen($loc_dest) > 33) {
    //     $this->SetFont('helvetica', '', 8);	
    //   }  	
    // }
		
	// 	$posy += 8;
	// 	$this->setY($posy);
	// 	$this->setX(22);
	// 	$this->MultiCell(80, 5 , $loc_dest, $bordes, 'L');
    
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
		$this->MultiCell(80, 5 , "DEVOLVER AL REMITENTE DE FORMA DIRECTA", $bordes, 'L');
		
		$posy += 7;
		$this->setY($posy);
		$this->lineaSep(0.3);
		
		$this->setY($posy+7);
		$this->setX(21.5);
    //$this->setX(27);
		$this->SetLineStyle(array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 4, 'color' => array(192,192,192)));
		$bordes = 1;
		$this->MultiCell(83, 30 , "", $bordes, 'C');
		//TEXTO DE INSTRUCCIONES DEL PIE////////////////////////////////////////////////////////
		$posy += 13;
		$this->SetTextColor(192,192,192);
		$this->SetFont('helvetica', 'B', 12);
		$this->setY($posy);
		$this->setX(40);
		$texto = "ENVIO NO PAGADO";
		$this->MultiCell(80, 22 , $texto, 0, 'L');
		
		$posy += 10;
		$this->SetFont('helvetica', 'B', 12);
		$this->setY($posy);
		$this->setX(23);
		$texto = "PEGAR AQUI LABELS O ESTAMPILLA";
		$this->MultiCell(95, 22 , $texto, 0, 'L');
		//$texto = "Importante: Se deja expresamente aclarado que MercadoLibre s�lo se limita a la publicaci�n de anuncios de sus usuarios y no es el propietario, no ha vendido y no ser� responsable por los art�culos entregados y/o contenidos en esta paquete, ya que el vendedor es la persona identificada en esta etiqueta.";
		
		//$this->MultiCell(80, 22 , $texto, $bordes, 'C', false, 1, $this->getX(), $this->getY(), true, 0, false, false, 20, 'M');
    //$this->writeHTMLCell(80, 22, $this->getX(), $this->getY(), $texto, $bordes, 1, 0, true, 'C', false);
		
	}
	public function addCn22(array $d, $pos = 'arriba'): void
    {
        $this->setPrintHeader(false);
        $this->setPrintFooter(false);
        $this->SetAutoPageBreak(false, 0);
        $this->SetMargins(0,0,0);
        // $this->AddPage('L', [self::PAGE_W, self::PAGE_H]);

        $fn = 'helvetica';
        if($pos == 'arriba'){
            $x = 34; $y = 10;
            $this->SetFont($fn,'B',13);
            $this->text($x, $y,"Para pegar en el paquete");
            $this->SetLineStyle([
                'width' => 0.3,
                'dash' => '2,2',
                'color' => [0,0,0] 
            ]);
            $this->Line($x+76, 18, $x+76, $y+180); 
            $this->SetLineStyle([
                'width' => 0.3,
                'dash' => 0,
                'color' => [0,0,0]
            ]);
             $x = 164; $y = 10;
             $this->SetFont($fn,'B',13);
             $this->text($x, $y,"Para pegar en el paquete");
             $this->StartTransform();
             $this->TranslateX(155);
             $this->TranslateY(25);
        }

        $m  = 1.0; // mm
        $this->SetDrawColor(0,0,0);
        $this->SetLineWidth(0.2);
        $this->Rect($m, $m, 74, 105, 'D');

        $x0 = 4;              
        $w  = self::PAGE_W - 8;

        // ========== HEADER ==========
        $this->SetFont($fn,'',10);
        $this->Text(2, 1,  'DECLARACIÓN');
        $this->Text(2, 4,'DE ADUANA');
        $this->SetFont($fn,'',6.0);
        $this->Text(2, 8, 'DÉCLARATION EN DOUANE');

        $this->Line(32, 1, 32, 5);
        $this->SetFont($fn,'',8);
        $this->Text(33, 1,  'Puede ser');
        $this->Text(33, 4,'abierto de oficio');
        $this->SetFont($fn,'',6.0);
        $this->Text(33, 7, 'Peut être ouvert d’office');

        $this->SetFont($fn,'B',15);
        $this->Text(56, 1,  'CN 22');
        
        // 
        $dividerY  = 11;
        $dividerLW = 0.2;
        $this->SetLineWidth($dividerLW);
        $this->Line($m, $dividerY, 76 - $m, $dividerY);

        $ruta_img = public_path("img/logohome2.jpg");
        $this->Image($ruta_img, 5,14,30, 0, 'jpg');

        $this->Line(44, 11, 44, 15);

        $this->SetFont($fn,'',8);
        $this->Text(45, 11,  'Importante!');
        $this->Text(45, 14,'Ver instrucciones');
        $this->Text(45, 17,'en Anexo.');
        $this->SetFont($fn,'',6);
        $this->Text(45,20, 'Important!');
        $this->Text(45,22, 'Voir instructions en annexe');

        $dividerY  = 25;
        $dividerLW = 0.2;
        $this->SetLineWidth($dividerLW);
        $this->Line($m, $dividerY, 76 - $m, $dividerY);

        //Check boxes
        $this->Rect(1, 25, 4, 4);
        $this->Rect(26, 25, 4, 4);
        $this->Rect(1, 29, 4, 4);
        $this->Rect(26,29, 4, 4);

        $this->SetFont($fn,'',5);
        $this->Text(5, 25,'Regalo');
        $this->SetFont($fn,'',3);
        $this->Text(5, 26.7,'Cadeau');

        $this->SetFont($fn,'',5);
        $this->Text(5, 28.5,'Documentos');
        $this->SetFont($fn,'',3);
        $this->Text(5, 30.5,'Documents');

        $this->SetFont($fn,'',5);
        $this->Text(30, 25,'Muestra comercial');
        $this->SetFont($fn,'',3);
        $this->Text(30, 26.7,'Échantillon commercial');

        $this->SetFont($fn,'',5);
        $this->Text(30, 28.5,'Otro');
        $this->SetFont($fn,'',3);
        $this->Text(30, 30.5,'Autre');

        $this->SetFont($fn,'',5);
        $this->Text(49, 28.5,'Marcar la o las casillas');
        $this->SetFont($fn,'',3);
        $this->Text(49, 30.5,'Cocher la ou les cases appropriées');


        // ========== TABLE ==========
        $tableY = 33;
        $this->SetY($tableY);
        $rowY = $this->GetY();
        $this->SetX($m);
        $this->SetFont($fn, '', 5);
        $this->MultiCell(
            46, 3, 
            "Cantidad y descripción detallada del contenido (1)",
            'LTR', 'L', false, 0, '', '', true, 0, false, true, 3.5, 'T'
        );

        $this->SetFont($fn, '', 3);
        $this->SetXY($m, $rowY + 3); 
        $this->MultiCell(
            46, 2.5,  
            "Quantité et description détaillée du contenu (1)",
            'LBR', 'L', false, 0, '', '', true, 0, false, true, 2.5, 'T'
        );

        $this->SetFont($fn, '', 4.7);
        $this->SetXY($m + 46, $rowY);
        $this->MultiCell(
            14, 4,
            "Peso (en kg) (2)",
            'LTR', 'L', false, 0, '', '', true, 0, false, true, 3, 'T'
        );

        $this->SetFont($fn, '', 3);
        $this->SetXY($m + 46, $rowY + 3);
        $this->MultiCell(
            14, 2.5,
            "Poids (en kg) (2)",
            'LBR', 'L', false, 0, '', '', true, 0, false, true, 2.5, 'T'
        );

        $this->SetFont($fn, '', 5);
        $this->SetXY($m + 60, $rowY);
        $this->MultiCell(
            14, 3,
            "Valor (3)",
            'LT', 'L', false, 0, '', '', true, 0, false, true, 3.5, 'T'
        );

        $this->SetFont($fn, '', 3);
        $this->SetXY($m + 60, $rowY + 3);
        $this->MultiCell(
            14, 2.5,
            "Valeur (3)",
            'LB', 'L', false, 1, '', '', true, 0, false, true, 2.5, 'T'
        );


        $this->SetX($m);
        $this->MultiCell(46, 27, '', 1, 'L', false, 0, '', '', true, 0, false, true, 26, 'T');
        $this->MultiCell(14, 27, '', 1, 'L', false, 0, '', '', true, 0, false, true, 26, 'T');
        $this->MultiCell(14, 27, '', 1, 'L', false, 1, '', '', true, 0, false, true, 26, 'T');

        $rowY  = $this->GetY();
        $rowH  = 18;         
        $col1W = 44; $col2W = 14; $col3W = 14;

        $esH = 7;              
        $frH = $rowH - $esH; 

        // Texto en español
        $this->SetFont($fn,'',5);
        $this->SetXY($m, $rowY);
        $this->MultiCell(
            $col1W + 2, $esH,
            "Sólo para los envíos comerciales N° tarifario del SA (4) y país de origen de las mercaderías (si se conoce) (5)",
            'LTR', 'L', false, 0, '', '', true, 0, false, true, $esH, 'T'
        );

        $this->SetFont($fn,'',3);
        $this->SetXY($m, $rowY + $esH );
        $this->MultiCell(
            $col1W + 2, 3,
            "Pour les envois commerciaux seulement N° tarifaire du SH (4) et pays d’origine des marchandises (si connu) (5)",
            'LBR', 'L', false, 0, '', '', true, 0, false, true, $frH, 'T'
        );

        $this->SetY($rowY + $rowH);


        $esH2 = 5;                 
        $frH2 = $rowH - $esH2;     

        $this->SetFont($fn,'',5);
        $this->SetXY($m + $col1W +2, $rowY);
        $this->MultiCell($col2W, $esH2,
        "Peso total (en kg) (6)",
        'LTR', 'L', false, 0, '', '', true, 0, false, true, $esH2, 'T');

        $this->SetFont($fn,'',3);
        $this->SetXY($m + $col1W + 2, $rowY + $esH2);
        $this->MultiCell($col2W, $frH2,
        "Poids total (en kg) (6)",
        'LBR', 'L', false, 0, '', '', true, 0, false, true, $frH2, 'T');

        $esH3 = 3;                 
        $frH3 = $rowH - $esH3;  

        $this->SetFont($fn,'',5);
        $this->SetXY($m + $col1W + $col2W + 2, $rowY);
        $this->MultiCell($col3W , $esH3,
        "Valor total (7)",
        'LTR', 'L', false, 0, '', '', true, 0, false, true, $esH3, 'T');

        $this->SetFont($fn,'',3);
        $this->SetXY($m + $col1W + $col2W + 2, $rowY + $esH3);
        $this->MultiCell($col3W, $frH3,
        "Valeur totale (7)",
        'LBR', 'L', false, 1, '', '', true, 0, false, true, $frH3, 'T');

        $this->SetY($rowY + $rowH);

        // FOOTER
        $this->SetX($m);
        $this->SetFont($fn,'',5);
        $this->MultiCell(74, 10,
            "El infrascrito, cuyo nombre y dirección figuran en el envío, certifica que la información dada en la presente declaración es exacta y que este envío no contiene ningún objeto peligroso o prohibido por la legislación o por la reglamentación postal o aduanera.\nFecha y firma del expedidor (8)",
            'LT',  
            'L', false, 1, '', '', true, 0, false, true, 10, 'T'
        );

        $this->SetX($m);
        $this->SetFont($fn,'',3);
        $this->MultiCell(
            72, 9,
            "Je, soussigné dont le nom et l’adresse figurent sur l’envoi, certifie que les renseignements donnés dans la présente déclaration sont exacts et que cet envoi ne contient aucun objet dangereux ou interdit par la législation ou par la réglementation postale ou douanière.\nDate et signature de l’expéditeur (8)",
            0,
            'L', false, 1, '', '', true, 0, false, true, 9, 'T'
        );


        $this->SetFont($fn,'',5);
        $this->Text(61, 101,'0104-00683');

        $get = function($key, $default=null) use ($d) {
        return isset($d[$key]) && $d[$key] !== '' ? $d[$key] : $default;
        };
        $num = function($v, $dec=2) {
            if ($v === null || $v === '') return '';
            return number_format((float)$v, $dec, ',', '.');
        };
        $drawCheck = function($x, $y) {
            $this->SetLineWidth(0.3);
            $this->Line($x+0.8, $y+0.8, $x+3.2, $y+3.2);
            $this->Line($x+0.8, $y+3.2, $x+3.2, $y+0.8);
            $this->SetLineWidth(0.2);
        };

        $categoria = strtolower('regalo');
            $map = [
            'regalo'    => [1, 25],
            'documento' => [1, 29],
            'muestra'   => [26,25],
            'otro'      => [26,29],
            'otros'     => [26,29],
            'mercancia' => [26,29],
        ];
        if (!isset($map[$categoria]) || !$categoria) {
            $categoria = 'otro';
        }
        if (isset($map[$categoria])) {
            [$cx, $cy] = $map[$categoria];
            $drawCheck($cx, $cy);
        }

        $m = 1.0;
        $col1X = $m;      $col1W = 44;
        $col2X = $m+44;   $col2W = 14;
        $col3X = $m+58;   $col3W = 14;

        $bodyY = 39;
        $this->SetFont('helvetica','',5);
        $this->SetXY($col1X+1, $bodyY);
        $lineasDesc = [];

        $cantidad = $get('cantidad_paquete', 1);
        $detalle  = $get('detalle_paquete', 'Sin detalle');
        $lineasDesc[] = "{$cantidad} × {$detalle}";

        // if ($get('contenido_paquete')) {
        //     $lineasDesc[] = "Contenido: ".$get('contenido_paquete');
        // }
        // if ($get('observaciones_paquete')) {
        //     $lineasDesc[] = "Obs.: ".$get('observaciones_paquete');
        // }

        $this->MultiCell($col1W-2, 0, implode("\n", $lineasDesc), 0, 'L', false, 0);

        $this->SetXY($col2X+1, $bodyY);
        $this->MultiCell($col2W-2, 0, $get('peso_paquete'), 3, 0, 'L', false, 0);

        $this->SetXY($col3X+1, $bodyY);
        $valorStr = $num($get('valor_paquete'), 2);
        $this->MultiCell($col3W-2, 0, $valorStr !== '' ? $valorStr : '', 0, 'L', false, 1);

        $totY = 73;

        $pesoTotal  = $get('peso_total');
        if ($pesoTotal === null || $pesoTotal === '') {
            $pesoTotal = ((float)$cantidad) * (float)$get('peso_paquete', 0);
        }
        $valorTotal = $get('valor_total');
        if ($valorTotal === null || $valorTotal === '') {
            $valorTotal = ((float)$cantidad) * (float)$get('valor_paquete', 0);
        }

        $this->SetFont('helvetica','',5);
        $this->SetXY($col1X + $col1W + 1, $totY);
        $this->MultiCell($col2W-2, 0, $pesoTotal, 3, 0, 'L', false, 0);

        $this->SetXY($col1X + $col1W + $col2W + 1, $totY);
        $this->MultiCell($col3W-2, 0, $num($valorTotal, 2), 0, 'L', false, 1);

        $miniY = 83;
        $pais = 'Argentina';

        $this->SetFont('helvetica','',6);
        $this->SetXY($m + 1, $miniY - 6);
        $this->MultiCell(
            $col1W - 2, 0,
            $pais,
            0, 'L', false, 1
        );

        $fechaHoy = date("d/m/Y");
        $nombreOrigen = $get('empresa_origen');
        $miniY = 105;

        $this->SetFont('helvetica','',5);
        $this->SetXY($m + 1, $miniY - 6);
        $this->MultiCell(
            $col1W - 2, 0,
            "Fecha: ".$fechaHoy."  Firma: ".$nombreOrigen,
            0, 'L', false, 1
        );
    }
	public function addContPage($pos = ''){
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
        $contentHeight = 125;
        $fn = 'helvetica';
        $offsetY = 0;
         if ($pos === 'arriba') {
            $x = 115;
            $y = 25;
            $this->SetFont($fn,'B',13);
            $this->text($x, $y,"Presentar en sucursal (no pegar)");

            $contentHeight = 125;
            $offsetY = ($pageHeight - $contentHeight) / 2 - 5;
            $offsetX = ($pageWidth - $contentWidth) / 2;
            $this->StartTransform();
            $this->TranslateY($offsetY);
            $this->TranslateX($offsetX);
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
	public function addCn23Page($pos): void
    {
        $this->setPrintHeader(false);
        $this->setPrintFooter(false);
        $this->SetAutoPageBreak(false, 0);
        $this->SetMargins(0,0,0);
        // $this->AddPage('L');

        $fn = 'helvetica';
        if($pos == 'abajo'){
            $this->StartTransform();
            $x = 15; $y = 155;
            $this->Rotate(90, $x,  $y);
            $this->SetFont($fn,'B',13);
            $this->text($x, $y,"Presentar en sucursal la hoja completa (no pegar)");
            $this->StopTransform();
            
            $this->StartTransform();
            $x_centro = 119;
            $y_centro = 119;
            $this->Rotate(90, $x_centro, $y_centro);

            $this->Scale(85, 85);
        }elseif($pos == 'izqabajo'){
            
            $this->StartTransform();
            $x_centro = 0;
            $y_centro = 155;
            $this->Translate($x_centro, $y_centro);
            // $this->Rotate(90, $x_centro, $y_centro);

            // $this->Scale(85, 85);
        }
        $m  = 0.6; // mm
        $anchopdf = 210;
        $altopdf = 148;
        $this->SetDrawColor(0,0,0);
        $this->SetLineWidth(0.2);
        $this->Rect($m, $m,  $anchopdf, $altopdf, 'D');

        $topMargin = 3;
        $leftMargin = 1;

        //Sección De
        $width  = 7;
        $height = 30;

        $this->SetXY($leftMargin, $topMargin);
        $this->SetX($m);
        $this->SetFont($fn,'',8);
        $this->MultiCell(
        $width,   // ancho
        $height,  // alto
        "De",       // texto
        'TB',        // borde (0=sin, 1=todo, LRTB=específico)
        'L',      // alineación (L=izq, C=centro, R=dcha, J=justificado)
        false,    // relleno (true/false)
        0,        // salto de línea (0=derecha, 1=debajo, 2=arriba)
        '',       // pos X (''=auto)
        '',       // pos Y (''=auto)
        true,     // reseth (reinicia altura línea)
        0,        // stretch (0=normal, 1=forzar ancho, etc.)
        false,    // isHTML (true=interpreta HTML)
        true,     // autopadding (true recomendado)
        $height,  // maxh (altura máxima, 0=ilimitada)
        'T'       // valign (T=arriba, M=medio, B=abajo)
        );

        $widthCampo  = 70;
        $hTitulo     = 3;
        $hTraduccion = 3;
        $x0 = 8;
        $y0 = 3;

        $this->Rect($x0, $y0, $widthCampo, $hTitulo + $hTraduccion);

        $this->SetFont($fn,'',8);
        $this->SetXY($x0 + 1, $y0 + 1);
        $this->Cell($widthCampo - 2, $hTitulo, "Nombre", 0, 0, 'L');

        $this->SetFont($fn,'',5);
        $this->SetXY($x0 + 1, $y0 + $hTitulo);
        $this->Cell($widthCampo - 2, $hTraduccion, "Nom", 0, 0, 'L');

        $x0 = 20;
        $col1W = 44;
        $NOM_APE_ORIG = $this->datos["NOM_APE_ORIG"] ?? '';
        $miniY = 3;
        $this->SetFont('helvetica','B',8);
        $this->SetXY($x0 + 1, $miniY + 1);
        $this->MultiCell(
            $col1W - 2, 0,
            $NOM_APE_ORIG,
            0, 'L', false, 1
        );

        $widthCampo  = 70;
        $hTitulo     = 3;
        $hTraduccion = 3;
        $x0 = 8;
        $y0 = 9;

        $this->Rect($x0, $y0, $widthCampo, $hTitulo + $hTraduccion);

        $this->SetFont($fn,'',8);
        $this->SetXY($x0 + 1, $y0 + 1);
        $this->Cell($widthCampo - 2, $hTitulo, "Empresa/Firma", 0, 0, 'L');

        $this->SetFont($fn,'',5);
        $this->SetXY($x0 + 1, $y0 + $hTitulo);
        $this->Cell($widthCampo - 2, $hTraduccion, "Société/Firme", 0, 0, 'L');

        $x0 = 29;
        $col1W = 44;
        $empresa_origen = $this->datos["RAZON_SOC_ORIG"] ?? '';
        $miniY = 9;
        $this->SetFont('helvetica','B',8);
        $this->SetXY($x0 + 1, $miniY + 1);
        $this->MultiCell(
            $col1W - 2, 0,
            $empresa_origen,
            0, 'L', false, 1
        );

        $widthCampo  = 35;
        $hTitulo     = 7;
        $hTraduccion = 5;
        $x0 = 78; 
        $y0 = 3; 

        $pad = 1;
        $innerW = $widthCampo - 2*$pad;

        $this->Rect($x0, $y0, $widthCampo, $hTitulo + $hTraduccion);

        $this->SetFont($fn, '', 7);
        $this->setCellHeightRatio(1.0);
        $this->MultiCell(
            $innerW,
            3.5,
            "Referencia aduanera del expedidor (si existe)",
            0, 'L', false,
            'L',
            $x0 + $pad,
            $y0 + $pad,
            true, 0, false, true,
            $hTitulo - 2*$pad,
            'T'
        );

        $this->SetFont($fn, '', 5);
        $this->setCellHeightRatio(1.0);
        $this->MultiCell(
            $innerW, 2.0,
            "Référence en douane de l'expéditeur (si elle existe)",
            0, 'L', false, 0,
            $x0 + $pad, $y0 + $hTitulo + 0.6,
            true, 0, false, true,
            $hTraduccion - 1.2*$pad,
            'T'
        );

        $widthCampo  = 92;
        $x0 = 113; $y0 = 3; $pad = 1;
        $innerW = $widthCampo - 2*$pad;

        $this->Rect($x0, $y0, $widthCampo, 31 + 5);
        $this->Image(public_path("img/logohome2.jpg"), 114, 7, 30, 0, 'jpg');

        $this->SetFont('helvetica','',12);
        $this->mc(114, 17, $innerW, "DECLARACIÓN DE ADUANA");

        $this->SetFont('helvetica','',10);
        $this->mc(114, 21, $innerW, "DÉCLARATION EN DOUANE");

        // Estas 2 líneas largas → MultiCell (evita cortes)
        $this->SetFont('helvetica','',7.6);
        $this->mc(114, 25, $innerW, "N° del envío (código de barras, si existe)");
        $this->mc(114, 28, $innerW, "Puede ser abierto de oficio");

        $this->SetFont('helvetica','',6);
        $this->mc(114, 33, $innerW, "N° de l’envoi (code à barres, s’il existe)");
        $this->mc(114, 36, $innerW, "Peut être ouvert d’office");

        $this->SetFont($fn,'B',12);
        $this->Text(180, 17,  'CN 23');

        $this->SetFont($fn,'B',8);
        $this->Text(180, 21,  '¡Importante!');

        $this->SetFont($fn,'',7);
        $this->Text(180, 25,  'Ver instrucciones');
        $this->SetFont($fn,'',7);
        $this->Text(180, 27,  'en Anexo.');

        $this->SetFont($fn,'',6);
        $this->Text(180, 33,  'Important!');
        $this->SetFont($fn,'',5);
        $this->Text(180, 36,  'Voir instructions en annexe');

        $widthCampo = 92; $x0 = 113; $y0 = 39; $pad = 1; $innerW = $widthCampo - 2*$pad;
        $this->Rect($x0, $y0, $widthCampo, 9.5 + 5);

        $this->SetFont('helvetica','',7.2);
        $this->mc(114, 40, $innerW,
            "Referencia del importador (si existe) (código fiscal/n° de IVA/código del importador) (facultativo)",
            '0', 'L', false, 0, 0, 'T', false, 1.0);

        $this->SetFont('helvetica','',5.6);
        $this->mc(114, 46, $innerW,
            "Référence de l’importateur (si elle existe) (code fiscal/N° de TVA/code de l’importateur) (facultatif)");

        $widthCampo = 92; $x0 = 113; $y0 = 53.5; $innerW = $widthCampo - 2*$pad;
        $this->Rect($x0, $y0, $widthCampo, 4.5 + 5);

        $this->SetFont('helvetica','',7.2);
        $this->mc(114, 55, $innerW, "Número de teléfono/fax/e-mail del importador (si se conocen)");
        $this->SetFont('helvetica','',5.6);
        $this->mc(114, 58, $innerW, "N° de téléphone/fax/e-mail de l’importateur (si connus)");

        $x0 = 178;
        $col1W = 44;
        $telefono_destino = $this->datos["TELEFONO_DEST"] ?? '';
        $miniY = 58;
        $this->SetFont('helvetica','B',7);
        $this->SetXY($x0 + 1, $miniY + 1);
        $this->MultiCell(
            $col1W - 2, 0,
            $telefono_destino,
            0, 'L', false, 1
        );

        $widthCampo  = 58;
        $hTitulo     = 8;
        $hTraduccion = 5;
        $x0 = 8; 
        $y0 = 63; 

        $pad = 1;
        $innerW = $widthCampo - 2*$pad;

        $this->Rect($x0, $y0, $widthCampo, $hTitulo + $hTraduccion);
        $this->SetFont($fn,'',7.6);
        $this->Text(8, 65,  'Descripción detallada del contenido (1)');
        $this->SetFont($fn,'',5.6);
        $this->Text(8, 68,  'Description détaillée du contenu (1)');

        $widthCampo  = 23;
        $hTitulo     = 8;
        $hTraduccion = 5;
        $x0 = 66; 
        $y0 = 63; 

        $pad = 1;
        $innerW = $widthCampo - 2*$pad;

        $this->Rect($x0, $y0, $widthCampo, $hTitulo + $hTraduccion);
        $this->SetFont($fn,'',7.6);
        $this->Text(66, 65,  'Cantidad (2)');
        $this->SetFont($fn,'',5.6);
        $this->Text(66, 68,  'Quantité (2)');

        $widthCampo  = 26;
        $hTitulo     = 8;
        $hTraduccion = 5;
        $x0 = 89; 
        $y0 = 63; 

        $pad = 1;
        $innerW = $widthCampo - 2*$pad;

        $this->Rect($x0, $y0, $widthCampo, $hTitulo + $hTraduccion);
        $this->SetFont($fn,'',7.6);
        $this->Text(89, 65,  'Peso neto (en kg) (3)');
        $this->SetFont($fn,'',5.6);
        $this->Text(89, 68,  'Poids net (en kg) (3)');

        $widthCampo  = 24;
        $hTitulo     = 8;
        $hTraduccion = 5;
        $x0 = 115; 
        $y0 = 63; 

        $pad = 1;
        $innerW = $widthCampo - 2*$pad;

        $this->Rect($x0, $y0, $widthCampo, $hTitulo + $hTraduccion);
        $this->SetFont($fn,'',7.6);
        $this->Text(115, 65,  'Valor (5)');
        $this->SetFont($fn,'',5.6);
        $this->Text(115, 68,  'Valeur (5)');

        $widthCampo  = 66;
        $hTitulo     = 2;
        $hTraduccion = 5;
        $x0 = 139; 
        $y0 = 63; 

        $pad = 1;
        $innerW = $widthCampo - 2*$pad;

        $this->Rect($x0, $y0, $widthCampo, $hTitulo + $hTraduccion);
        $this->SetFont($fn,'I',7.6);
        $this->Text(139, 64,  'Sólo para envíos comerciales');
        $this->SetFont($fn,'I',5.6);
        $this->Text(139, 67,  'Pour les envois commerciaux seulement');

        $widthCampo  = 26.5;
        $hTitulo     = 1;
        $hTraduccion = 5;
        $x0 = 139; 
        $y0 = 70; 

        $pad = 1;
        $innerW = $widthCampo - 2*$pad;

        $this->Rect($x0, $y0, $widthCampo, $hTitulo + $hTraduccion);
        $this->SetFont($fn,'',7.6);
        $this->Text(139, 71,  'N° tarifario del SA (7)');
        $this->SetFont($fn,'',5.6);
        $this->Text(139, 73.5,  'N° tarifaire du SH (7)');

        $widthCampo  = 39.5;
        $hTitulo     = 1;
        $hTraduccion = 5;
        $x0 = 165.5; 
        $y0 = 70; 

        $pad = 1;
        $innerW = $widthCampo - 2*$pad;

        $this->Rect($x0, $y0, $widthCampo, $hTitulo + $hTraduccion);
        $this->SetFont($fn,'',6.5);
        $this->Text(165.5, 71,  'País de orígen de las mercaderías (8)');
        $this->SetFont($fn,'',5.6);
        $this->Text(165.5, 73.5,  'Pays d’origine des marchandises (8)');

        // Primera fila
        $widthCampo  = 58;
        $hTitulo     = 6;
        $x0 = 8; 
        $baseY = 76;
        $distanciaFila = 6;
        $maxFilas = 4;

        $pad = 1;
        $innerW = $widthCampo - 2*$pad;

        for ($i = 0; $i < $maxFilas; $i++) {
            $fila = $this->detalles[$i] ?? ['DETALLE' => '', 'OBSERVACIONES' => ''];
            
            $detalle = trim($fila['DETALLE']);
            $obs = trim($fila['OBSERVACIONES']);

            $texto = '';
            if ($detalle || $obs) {
                $texto = "{$detalle}";
                if ($obs !== '') $texto .= " - {$obs}";
            }

            $y0 = $baseY + ($i * $distanciaFila);

            $this->Rect($x0, $y0, $widthCampo, $hTitulo);
            $this->SetFont($fn, 'B', 6.5);
            $this->SetXY($x0 + $pad, $y0 + 1.5);
            $this->MultiCell($innerW, $hTitulo - 2, $texto, 0, 'L', false);
        }

        // Quinta fila (8 mm)
        $hTitulo = 8;
        $y0 = 100;
        $this->Rect($x0, $y0, $widthCampo, $hTitulo);
        $this->SetXY($x0 + $pad, $y0 + 1.5);
        $this->MultiCell($innerW, $hTitulo - 2, '', 0, 'L', false);

       $widthCampo  = 23;
        $hTitulo     = 6;
        $x0 = 66;  
        $pad = 1;
        $innerW = $widthCampo - 2*$pad;
        $baseY = 76;
        $distanciaFila = 6;
        $maxFilas = 4;

        for ($i = 0; $i < $maxFilas; $i++) {
            $fila = $this->detalles[$i] ?? ['CANTIDAD' => ''];
            $cantidad_paquete = trim($fila['CANTIDAD']);

            $y0 = $baseY + ($i * $distanciaFila);

            $this->Rect($x0, $y0, $widthCampo, $hTitulo);
            $this->SetFont($fn, 'B', 6.5);
            $this->SetXY($x0 + $pad, $y0 + 1.5);
            $this->MultiCell($innerW, $hTitulo - 2, $cantidad_paquete, 0, 'L', false);
        }

        // Quinta fila (8 mm)
        $hTitulo = 8;
        $y0 = 100;
        $this->Rect($x0, $y0, $widthCampo, $hTitulo);
        $this->SetXY($x0 + $pad, $y0 + 1.5);
        $this->MultiCell($innerW, $hTitulo - 2, '', 0, 'L', false);


        $hTitulo = 8;
        $y0 = 100;
        $this->Rect($x0, $y0, $widthCampo, $hTitulo);
        $this->SetFont($fn,'',6.5);
        $this->SetXY($x0 + $pad, $y0 + 1.5);
        $this->MultiCell($innerW, $hTitulo - 2, '', 0, 'L', false);

       // === Peso neto ===
        $widthCampo  = 26;
        $hTitulo     = 6;
        $x0 = 89;  
        $pad = 1;
        $innerW = $widthCampo - 2*$pad;

        // Primera fila
        $y0 = 76;
        $this->Rect($x0, $y0, $widthCampo, $hTitulo);
        $this->SetFont($fn,'',6.5);
        $this->SetXY($x0 + $pad, $y0 + 1.5);
        $this->MultiCell($innerW, $hTitulo - 2, '', 0, 'L', false);

        // Segunda fila
        $y0 = 82;
        $this->Rect($x0, $y0, $widthCampo, $hTitulo);
        $this->SetXY($x0 + $pad, $y0 + 1.5);
        $this->MultiCell($innerW, $hTitulo - 2, '', 0, 'L', false);

        // Tercera fila
        $y0 = 88;
        $this->Rect($x0, $y0, $widthCampo, $hTitulo);
        $this->SetXY($x0 + $pad, $y0 + 1.5);
        $this->MultiCell($innerW, $hTitulo - 2, '', 0, 'L', false);

        // Cuarta fila
        $y0 = 94;
        $this->Rect($x0, $y0, $widthCampo, $hTitulo);
        $this->SetXY($x0 + $pad, $y0 + 1.5);
        $this->MultiCell($innerW, $hTitulo - 2, '', 0, 'L', false);

        // Quinta fila (8 mm)
        $hTitulo = 8;
        $y0 = 100;
        $this->Rect($x0, $y0, $widthCampo, $hTitulo);
        $this->SetXY($x0 + $pad, $y0 + 1.5);
        $this->MultiCell($innerW, $hTitulo - 2, '', 0, 'L', false);


        $widthCampo  = 26;
        $hTitulo     = 8;
        $x0 = 89;  
        $y0 = 100; 

        $pad = 1;
        $innerW = $widthCampo - 2*$pad;
        $peso_paquete = $this->datos["PESO_PROD"] ?? '';

        $this->Rect($x0, $y0, $widthCampo, $hTitulo);
        $this->SetFont($fn,'',7);
        $this->Text(89, 101,  'Peso bruto total (4)');
        $this->SetFont($fn,'B',7);
        $this->Text(104, 103.5,  $peso_paquete.' KG');
        $this->SetFont($fn,'',5);
        $this->Text(89, 103.5,  'Poids brut total (4)');

        

       // === Valor ===
        $widthCampo  = 24;
        $hTitulo     = 6;
        $x0 = 115;  
        $pad = 1;
        $innerW = $widthCampo - 2*$pad;
        $baseY = 76;
        $distanciaFila = 6;
        $maxFilas = 4;

        for ($i = 0; $i < $maxFilas; $i++) {
            $fila = $this->detalles[$i] ?? ['VALOR' => ''];
            $valor_paquete = trim($fila['VALOR']);

            $y0 = $baseY + ($i * $distanciaFila);

            $this->Rect($x0, $y0, $widthCampo, $hTitulo);
            $this->SetFont($fn, 'B', 6.5);
            $this->SetXY($x0 + $pad, $y0 + 1.5);
            $this->MultiCell($innerW, $hTitulo - 2, $valor_paquete, 0, 'L', false);
        }

        // Quinta fila (8 mm)
        $hTitulo = 8;
        $y0 = 100;
        $this->Rect($x0, $y0, $widthCampo, $hTitulo);
        $this->SetXY($x0 + $pad, $y0 + 1.5);
        $this->MultiCell($innerW, $hTitulo - 2, '', 0, 'L', false);

        $widthCampo  = 24;
        $hTitulo     = 8;
        $x0 = 115;   
        $y0 = 100; 

        $pad = 1;
        $innerW = $widthCampo - 2*$pad;
        $valor_paquete = '';

        $this->Rect($x0, $y0, $widthCampo, $hTitulo);
        $this->SetFont($fn,'',7);
        $this->Text(115, 101,  'Valor total (6)');
        $this->SetFont($fn,'B',7);
        $this->Text(130, 103.5,  $valor_paquete);
        $this->SetFont($fn,'',5);
        $this->Text(115, 103.5,  'Valeur totale (6)');

        //Tarifario
        $widthCampo  = 26.5;
        $hTitulo     = 6;
        $x0 = 139;  
        $pad = 1;
        $innerW = $widthCampo - 2*$pad;

        foreach ([76, 82, 88, 94] as $y0) {
            $this->Rect($x0, $y0, $widthCampo, $hTitulo);

            $this->SetFont($fn,'',6.2);
            $this->SetXY($x0 + $pad, $y0 + 1.5);
            $this->MultiCell($innerW, $hTitulo - 2, '', 0, 'L', false);
        }

        $widthCampo  = 66;
        $hTitulo     = 8;
        $x0 = 139;  
        $y0 = 100; 

        $pad = 1;
        $innerW = $widthCampo - 2*$pad;

        $this->Rect($x0, $y0, $widthCampo, $hTitulo);
        $this->SetFont($fn,'',7);
        $this->Text(139, 101,  'Gastos de porte/Gastos (9)');
        $this->SetFont($fn,'',5);
        $this->Text(139, 103.5,  'Frais de port/Frais (9)');

        //Pais de origen
        $widthCampo  = 39.5;
        $hTitulo     = 6;
        $x0 = 165.5;  
        $pad = 1;
        $innerW = $widthCampo - 2*$pad;

        foreach ([76, 82, 88, 94] as $y0) {
            $this->Rect($x0, $y0, $widthCampo, $hTitulo);

            $this->SetFont($fn,'',6.2);
            $this->SetXY($x0 + $pad, $y0 + 1.5);
            $this->MultiCell($innerW, $hTitulo - 2, '', 0, 'L', false);
        }


        //Checkbox
        $widthCampo  = 131;
        $hTitulo     = 12;
        $x0 = 8; 
        $y0 = 108; 

        $pad = 1;
        $innerW = $widthCampo - 2*$pad;

        $this->Rect($x0, $y0, $widthCampo, $hTitulo);
        
        $this->Rect(8, 112, 4, 4);
        $this->Rect(8, 116, 4, 4);
        
        $this->Rect(53, 108, 4, 4);
        $this->Rect(53, 112, 4, 4);
        $this->Rect(53, 116, 4, 4);

        $this->SetFont($fn,'',5.5);
        $this->Text(9, 109,  'Categoría del envío(10)');
        $this->SetFont($fn,'',5);
        $this->Text(30, 109,  'Catégorie de l’envoi (10)');
        $this->SetFont($fn,'',7);
        $this->Text(12, 113,  'Regalo');
        $this->SetFont($fn,'',5);
        $this->Text(21, 113.5,  'Cadeau');
        $this->SetFont($fn,'',7);
        $this->Text(12, 117,  'Documento');
        $this->SetFont($fn,'',5);
        $this->Text(26, 117.5,  'Document');

        $this->SetFont($fn,'',7);
        $this->Text(57, 109, 'Muestra comercial');
        $this->SetFont($fn,'',5.5);
        $this->Text(78, 109, 'Échantillon commercial');

        $this->SetFont($fn,'',7);
        $this->Text(57, 113, 'Mercadería devuelta');
        $this->SetFont($fn,'',5.5);
        $this->Text(80, 113, 'Marchandise retournée');

        $this->SetFont($fn,'',7);
        $this->Text(57, 117, 'Otro');
        $this->SetFont($fn,'',5.5);
        $this->Text(63, 117, 'Autre');

        $this->SetFont($fn,'',7);
        $this->Text(101, 109, 'Explicación:');
        $this->SetFont($fn,'',5.5);
        $this->Text(115, 109, 'Explanation:');

        //observaciones
        $widthCampo = 131; $x0 = 8; $y0 = 120; $pad = 1; $innerW = $widthCampo - 2*$pad;
        $this->Rect($x0, $y0, $widthCampo, 15);

        $this->SetFont($fn,'',6.9);
        $this->mc(
            8 + $pad, 121, $innerW,
            "Observaciones (11): p.ej. mercadería sujeta a cuarentena/a controles sanitarios, fitosanitarios o a otras restricciones",
            '0','L',false,0,0,'T',false,1.0
        );

        $this->SetFont('helvetica','',5.6);
        $this->mc(
            8 + $pad, 124, $innerW,
            "Observations (11) : p. ex. marchandise soumise à la quarantaine/à des contrôles sanitaires, phytosanitaires ou à d’autres restrictions"
        );

        $x0 = 8;
        $col1W = 44;
        $observaciones_paquete = '';
        $miniY = 126;
        $this->SetFont('helvetica','',7);
        $this->SetXY($x0 + 1, $miniY + 1);
        $this->MultiCell(
            $col1W - 2, 0,
            $observaciones_paquete,
            0, 'L', false, 1
        );
        //checkbox 2

        $widthCampo  = 43.6;
        $hTitulo     = 10;
        $x0 = 8; 
        $y0 = 135; 

        $pad = 1;
        $innerW = $widthCampo - 2*$pad;

        $this->Rect($x0, $y0, $widthCampo, $hTitulo);
        $this->Rect(8, 135, 4, 4);

        $this->SetFont($fn,'',7);
        $this->Text(12, 136,  'Licencia (12)');
        $this->SetFont($fn,'',5.5);
        $this->Text(27, 136, 'Licence (12)');

        $this->SetFont($fn,'',7);
        $this->Text(8, 140,  'N° de la(s) licencia(s)');
        $this->SetFont($fn,'',5);
        $this->Text(8, 143,  'N° de la/les licence(s)');

        $widthCampo  = 43.6;
        $hTitulo     = 10;
        $x0 = 51.6; 
        $y0 = 135; 

        $pad = 1;
        $innerW = $widthCampo - 2*$pad;

        $this->Rect($x0, $y0, $widthCampo, $hTitulo);
        $this->Rect(51.6, 135, 4, 4);
        $this->SetFont($fn,'',7);
        $this->Text(55, 136,  'Certificado (13)');
        $this->SetFont($fn,'',5.5);
        $this->Text(73, 136, 'Certificat (13)');

        $this->SetFont($fn,'',7);
        $this->Text(51.6, 140,  'N° del/de los certificado(s)');
        $this->SetFont($fn,'',5);
        $this->Text(51.6, 143,  'N° du/des certificat(s)');

        $widthCampo  = 43.6;
        $hTitulo     = 10;
        $x0 = 95.2; 
        $y0 = 135; 

        $pad = 1;
        $innerW = $widthCampo - 2*$pad;

        $this->Rect($x0, $y0, $widthCampo, $hTitulo);
        $this->Rect(95.2, 135, 4, 4);
        $this->SetFont($fn,'',7);
        $this->Text(99, 136,  'Factura (14)');
        $this->SetFont($fn,'',5.5);
        $this->Text(115, 136, 'Facture (14)');
        $this->SetFont($fn,'',7);
        $this->Text(95.2, 140,  'N° de la factura');
        $this->SetFont($fn,'',5);
        $this->Text(95.2, 143,  'N° de la facture');

        //gastos
        $widthCampo  = 66;
        $hTitulo     = 8;
        $hTraduccion = 5;
        $x0 = 139; 
        $y0 = 108; 

        $pad = 1;
        $innerW = $widthCampo - 2*$pad;

        $this->Rect($x0, $y0, $widthCampo, $hTitulo + $hTraduccion);
        $this->SetFont($fn,'',7.6);
        $this->Text(139, 109,  'Oficina de origen/Fecha de depósito');
        $this->SetFont($fn,'',5.6);
        $this->Text(139, 112,  'Bureau d’origine / Date de dépôt');

        //firma
        $widthCampo  = 66;
        $hTitulo     = 19.2;
        $hTraduccion = 5;
        $x0 = 139; 
        $y0 = 120.9; 

        $pad = 1;
        $innerW = $widthCampo - 2*$pad;

        $this->Rect($x0, $y0, $widthCampo, $hTitulo + $hTraduccion);
        $this->SetFont($fn,'',5.5);
        $this->Text(139, 122,  'Certifico que la información dada en la presente declaración de aduana es');
        $this->Text(139, 124,  'exacta y que este envío no contiene ningún objeto peligroso o prohibido');
        $this->Text(139, 126,  'por la legislación o por la reglamentación postal o aduanera.');
        $this->SetFont($fn,'',4.5);
        $this->Text(139, 128, 'Je certifie que les informations fournies dans la présente déclaration en douane sont');
        $this->Text(139, 130, 'exactes et que cet envoi ne contient aucun objet dangereux ou interdit par la législation');
        $this->Text(139, 132, 'ou la réglementation postale ou douanière.');

        $this->SetFont($fn,'',7);
        $this->Text(139, 136,  'Fecha y firma del expedidor (15)');
        $this->SetFont($fn,'',5);
        $this->Text(175, 136.8,  'Date et signature de l’expéditeur (15)');

        $x0 = 139;
        $col1W = 44;
        $fechaHoy = date("d/m/Y");
        $nombreOrigen = 'test';
        $miniY = 139;
        $this->SetFont('helvetica','',7);
        $this->SetXY($x0 + 1, $miniY + 1);
        $this->MultiCell(
            $col1W - 2, 0,
            "",
            0, 'L', false, 1
        ); 
        

        $widthCampo  = 105;
        $hTitulo     = 3;
        $hTraduccion = 3;
        $x0 = 8;
        $y0 = 15;

        $this->Rect($x0, $y0, $widthCampo, $hTitulo + $hTraduccion);

        $this->SetFont($fn,'',8);
        $this->SetXY($x0 + 1, $y0 + 1);
        $this->Cell($widthCampo - 2, $hTitulo, "Calle", 0, 0, 'L');

        $this->SetFont($fn,'',5);
        $this->SetXY($x0 + 1, $y0 + $hTitulo);
        $this->Cell($widthCampo - 2, $hTraduccion, "Rue", 0, 0, 'L');

        $x0 = 17;
        $col1W = 44;
        $direccion_origen = $this->datos['DIRECCION_ORIG'] ?? '';
        $miniY = 15;
        $this->SetFont('helvetica','B',8);
        $this->SetXY($x0 + 1, $miniY + 1);
        $this->MultiCell(
            $col1W - 2, 0,
            $direccion_origen,
            0, 'L', false, 1
        );

        $widthCampo  = 50;
        $hTitulo     = 3;
        $hTraduccion = 3;
        $x0 = 8;
        $y0 = 21;

        $this->Line($x0, $y0, $x0, $y0 + $hTitulo + $hTraduccion);
        $this->Line($x0, $y0, $x0 + $widthCampo, $y0);                            
        $this->Line($x0, $y0 + $hTitulo + $hTraduccion, $x0 + $widthCampo, $y0 + $hTitulo + $hTraduccion);

        $this->SetFont($fn,'',8);
        $this->SetXY($x0 + 1, $y0 + 1);
        $this->Cell($widthCampo - 2, $hTitulo, "Código postal", 0, 0, 'L');

        $this->SetFont($fn,'',5);
        $this->SetXY($x0 + 1, $y0 + $hTitulo);
        $this->Cell($widthCampo - 2, $hTraduccion, "Code postal", 0, 0, 'L');

        $x0 = 27;
        $col1W = 44;
        $codigo_postal_origen = $this->datos['CP_ORIG'] ?? '';
        $miniY = 21;
        $this->SetFont('helvetica','B',8);
        $this->SetXY($x0 + 1, $miniY + 1);
        $this->MultiCell(
            $col1W - 2, 0,
            $codigo_postal_origen,
            0, 'L', false, 1
        );

        $widthCampo  = 55;
        $hTitulo     = 3;
        $hTraduccion = 3;
        $x0 = 58;
        $y0 = 21;

        $this->Line($x0, $y0, $x0 + $widthCampo, $y0);                                       
        $this->Line($x0 + $widthCampo, $y0, $x0 + $widthCampo, $y0 + $hTitulo + $hTraduccion); 
        $this->Line($x0, $y0 + $hTitulo + $hTraduccion, $x0 + $widthCampo, $y0 + $hTitulo + $hTraduccion); 

        $this->SetFont($fn,'',8);
        $this->SetXY($x0 + 1, $y0 + 1);
        $this->Cell($widthCampo - 2, $hTitulo, "Ciudad", 0, 0, 'L');

        $this->SetFont($fn,'',5);
        $this->SetXY($x0 + 1, $y0 + $hTitulo);
        $this->Cell($widthCampo - 2, $hTraduccion, "Ville", 0, 0, 'L');

        $x0 = 69;
        $col1W = 44;
        $ciudad_origen = $this->datos['PROV_ORIG'] ?? '';
        $miniY = 21;
        $this->SetFont('helvetica','B',8);
        $this->SetXY($x0 + 1, $miniY + 1);
        $this->MultiCell(
            $col1W - 2, 0,
            $ciudad_origen,
            0, 'L', false, 1
        );

        $widthCampo  = 105;
        $hTitulo     = 3;
        $hTraduccion = 3;
        $x0 = 8;
        $y0 = 27;

        $this->Rect($x0, $y0, $widthCampo, $hTitulo + $hTraduccion);

        $this->SetFont($fn,'',8);
        $this->SetXY($x0 + 1, $y0 + 1);
        $this->Cell($widthCampo - 2, $hTitulo, "Pais", 0, 0, 'L');

        $this->SetFont($fn,'',5);
        $this->SetXY($x0 + 1, $y0 + $hTitulo);
        $this->Cell($widthCampo - 2, $hTraduccion, "Pays", 0, 0, 'L');

        $x0 = 16;
        $col1W = 44;
        $pais = $this->datos['PAIS_ORIG'] ?? 'Argentina';
        $miniY = 27;
        $this->SetFont('helvetica','B',8);
        $this->SetXY($x0 + 1, $miniY + 1);
        $this->MultiCell(
            $col1W - 2, 0,
            $pais,
            0, 'L', false, 1
        );


        // Sección A
        $widthCampo  = 7;
        $hTitulo     = 30;
        $x0 = 1;
        $y0 = 33;

        $this->SetXY($x0, $y0);
        $this->SetFont($fn,'',8);
        $this->MultiCell($width,$height,"A",'B','L',false,0,'','',true,0,false,true,$height,'T');

        $widthCampo  = 105;
        $hTitulo     = 3;
        $hTraduccion = 3;
        $x0 = $this->GetX();
        $y0 = $this->GetY();

        $this->Rect($x0, $y0, $widthCampo, $hTitulo + $hTraduccion);

        $this->SetFont($fn,'',8);
        $this->SetXY($x0 + 1, $y0 + 1);
        $this->Cell($widthCampo - 2, $hTitulo, "Nombre", 0, 0, 'L');

        $this->SetFont($fn,'',5);
        $this->SetXY($x0 + 1, $y0 + $hTitulo);
        $this->Cell($widthCampo - 2, $hTraduccion, "Nom", 0, 0, 'L');

        $x0 = 20;
        $col1W = 44;
        $nombre_destino = $this->datos['NOM_APE_DEST'] ?? '';
        $miniY = 33;
        $this->SetFont('helvetica','B',8);
        $this->SetXY($x0 + 1, $miniY + 1);
        $this->MultiCell(
            $col1W - 2, 0,
            $nombre_destino,
            0, 'L', false, 1
        );

        $widthCampo  = 105;
        $hTitulo     = 3;
        $hTraduccion = 3;
        $x0 = 8;
        $y0 = 39;

        $this->Rect($x0, $y0, $widthCampo, $hTitulo + $hTraduccion);

        $this->SetFont($fn,'',8);
        $this->SetXY($x0 + 1, $y0 + 1);
        $this->Cell($widthCampo - 2, $hTitulo, "Empresa/Firma", 0, 0, 'L');

        $this->SetFont($fn,'',5);
        $this->SetXY($x0 + 1, $y0 + $hTitulo);
        $this->Cell($widthCampo - 2, $hTraduccion, "Société/Firme", 0, 0, 'L');

        $x0 = 29;
        $col1W = 44;
        $razon_social_destino = $this->datos['RAZON_SOC_DEST'] ?? '';
        $miniY = 39;
        $this->SetFont('helvetica','B',8);
        $this->SetXY($x0 + 1, $miniY + 1);
        $this->MultiCell(
            $col1W - 2, 0,
            $razon_social_destino,
            0, 'L', false, 1
        );

        $widthCampo  = 105;
        $hTitulo     = 3;
        $hTraduccion = 3;
        $x0 = 8;
        $y0 = 45;

        $this->Rect($x0, $y0, $widthCampo, $hTitulo + $hTraduccion);

        $this->SetFont($fn,'',8);
        $this->SetXY($x0 + 1, $y0 + 1);
        $this->Cell($widthCampo - 2, $hTitulo, "Calle", 0, 0, 'L');

        $this->SetFont($fn,'',5);
        $this->SetXY($x0 + 1, $y0 + $hTitulo);
        $this->Cell($widthCampo - 2, $hTraduccion, "Rue", 0, 0, 'L');

        $x0 = 16;
        $col1W = 44;
        $direccion_destino = $this->datos['DIRECCION_DEST'] ?? '';
        $miniY = 45;
        $this->SetFont('helvetica','B',8);
        $this->SetXY($x0 + 1, $miniY + 1);
        $this->MultiCell(
            $col1W - 2, 0,
            $direccion_destino,
            0, 'L', false, 1
        );


        $widthCampo  = 50;
        $hTitulo     = 3;
        $hTraduccion = 3;
        $x0 = 8;
        $y0 = 51;

        $this->Line($x0, $y0, $x0, $y0 + $hTitulo + $hTraduccion);
        $this->Line($x0, $y0, $x0 + $widthCampo, $y0);                            
        $this->Line($x0, $y0 + $hTitulo + $hTraduccion, $x0 + $widthCampo, $y0 + $hTitulo + $hTraduccion);

        $this->SetFont($fn,'',8);
        $this->SetXY($x0 + 1, $y0 + 1);
        $this->Cell($widthCampo - 2, $hTitulo, "Código postal", 0, 0, 'L');

        $this->SetFont($fn,'',5);
        $this->SetXY($x0 + 1, $y0 + $hTitulo);
        $this->Cell($widthCampo - 2, $hTraduccion, "Code postal", 0, 0, 'L');

        $x0 = 27;
        $col1W = 44;
        $codigo_postal_destino = $this->datos['CP_DEST'] ?? '';
        $miniY = 51;
        $this->SetFont('helvetica','B',8);
        $this->SetXY($x0 + 1, $miniY + 1);
        $this->MultiCell(
            $col1W - 2, 0,
            $codigo_postal_destino,
            0, 'L', false, 1
        );

        $widthCampo  = 55;
        $hTitulo     = 3;
        $hTraduccion = 3;
        $x0 = 58;
        $y0 = 51;

        $this->Line($x0, $y0, $x0 + $widthCampo, $y0);                                       
        $this->Line($x0 + $widthCampo, $y0, $x0 + $widthCampo, $y0 + $hTitulo + $hTraduccion); 
        $this->Line($x0, $y0 + $hTitulo + $hTraduccion, $x0 + $widthCampo, $y0 + $hTitulo + $hTraduccion); 

        $this->SetFont($fn,'',8);
        $this->SetXY($x0 + 1, $y0 + 1);
        $this->Cell($widthCampo - 2, $hTitulo, "Ciudad", 0, 0, 'L');

        $this->SetFont($fn,'',5);
        $this->SetXY($x0 + 1, $y0 + $hTitulo);
        $this->Cell($widthCampo - 2, $hTraduccion, "Ville", 0, 0, 'L');

        $x0 = 69;
        $col1W = 44;
        $ciudad_destino = $this->datos['PROV_DEST'] ?? '';
        $miniY = 51;
        $this->SetFont('helvetica','B',8);
        $this->SetXY($x0 + 1, $miniY + 1);
        $this->MultiCell(
            $col1W - 2, 0,
            $ciudad_destino,
            0, 'L', false, 1
        );

        $widthCampo  = 105;
        $hTitulo     = 3;
        $hTraduccion = 3;
        $x0 = 8;
        $y0 = 57;

        $this->Rect($x0, $y0, $widthCampo, $hTitulo + $hTraduccion);

        $this->SetFont($fn,'',8);
        $this->SetXY($x0 + 1, $y0 + 1);
        $this->Cell($widthCampo - 2, $hTitulo, "Pais", 0, 0, 'L');

        $this->SetFont($fn,'',5);
        $this->SetXY($x0 + 1, $y0 + $hTitulo);
        $this->Cell($widthCampo - 2, $hTraduccion, "Pays", 0, 0, 'L');

        $x0 = 15;
        $col1W = 44;
        $pais_destino = $this->datos['PAIS_DEST'] ?? '';
        $miniY = 57;
        $this->SetFont('helvetica','B',8);
        $this->SetXY($x0 + 1, $miniY + 1);
        $this->MultiCell(
            $col1W - 2, 0,
            $pais_destino,
            0, 'L', false, 1
        );

        $this->SetFont($fn,'',8);
        $this->StartTransform();
        $this->Rotate(90, 1, 135);
        $this->text(1.5, 138, '0109-01078');
        $this->StopTransform();
    }
	public function addCP71($pos = ''){
        $this->setPrintHeader(false);
        $this->setPrintFooter(false);
        $this->SetAutoPageBreak(false, 0);
        $this->SetMargins(0,0,0);
        // $this->AddPage('L', [self::PAGE_W, self::PAGE_H]);

        $pageWidth  = $this->getPageWidth();
        $pageHeight = $this->getPageHeight();

        $fn = 'helvetica';
        if($pos == 'abajo'){
            $this->StartTransform();
            $x = 15; $y = 155;
            $this->Rotate(90, $x,  $y);
            $this->SetFont($fn,'B',13);
            $this->text($x, $y,"Presentar en sucursal la hoja completa (no pegar)");
            $this->StopTransform();
            $x_centro = 125;
            $y_centro = 150;
            $this->StartTransform();
            $this->Rotate(90, $x_centro, $y_centro);

            $this->StartTransform();
            $this->Scale(85, 85);
        }elseif($pos == 'izqabajo'){
            
            $this->StartTransform();
            $x_centro = -43;
            $y_centro = 120;
            $this->Translate($x_centro, $y_centro);

            $this->StartTransform();
            // $this->Scale(85, 85);
        }

        $m  = 0.6; // mm
        $contentWidth  = 210;
        $contentHeight = 148;

        $offsetX = ($pageWidth - $contentWidth) / 2 - $m;
        $offsetY = ($pageHeight - $contentHeight) / 2 - $m;

        $this->StartTransform();
        $this->Translate($offsetX, $offsetY);

        
        $this->SetDrawColor(0,0,0);
        $this->SetLineWidth(0.2);
        // $this->Rect($m, $m, 210, 148, 'D');

        $ruta_img = public_path("img/logohome2.jpg");
        $this->Image($ruta_img, 3,4,35, 0, 'jpg');


        $topMargin = 16;
        $leftMargin = 3;
        $width  = 7;
        $height = 23;

        $this->SetXY($leftMargin, $topMargin);
        $this->SetFont($fn,'',9);
        $this->MultiCell(
        $width,   // ancho
        $height,  // alto
        "De",       // texto
        'TBR',        // borde (0=sin, 1=todo, LRTB=específico)
        'L',      // alineación (L=izq, C=centro, R=dcha, J=justificado)
        false,    // relleno (true/false)
        0,        // salto de línea (0=derecha, 1=debajo, 2=arriba)
        '',       // pos X (''=auto)
        '',       // pos Y (''=auto)
        true,     // reseth (reinicia altura línea)
        0,        // stretch (0=normal, 1=forzar ancho, etc.)
        false,    // isHTML (true=interpreta HTML)
        true,     // autopadding (true recomendado)
        $height,  // maxh (altura máxima, 0=ilimitada)
        'T'       // valign (T=arriba, M=medio, B=abajo)
        );

        $widthCampo  = 95;
        $hTitulo     = 23;
        $x0 = 10; 
        $y0 = 16;

        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'RTB',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );

        $x =10; $y = 16;
        $this->SetFont($fn,'',8);
        $this->text($x, $y,"Nombre y dirección del expedidor");

        $x =54; $y = 17;
        $this->SetFont($fn,'',5);
        $this->text($x, $y,"Nom et adresse de l'expéditeur");

        $widthCampo  = 5;
        $hTitulo     = 2;
        $x0 = 80; 
        $y0 = 16;


        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'L',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );
        $x =80; $y = 16;
        $this->SetFont($fn,'',8);
        $this->text($x, $y,"Referencia del ex-");
        $x =80; $y = 19;
        $this->SetFont($fn,'',8);
        $this->text($x, $y,"pedidor (si existe)");
        $x =80; $y = 23;
        $this->SetFont($fn,'',5);
        $this->text($x, $y,"Référence de l'expé-");
        $x =80; $y = 25;
        $this->SetFont($fn,'',5);
        $this->text($x, $y,"diteur (si ele existe)");

        $x =105; $y = 11;
        $this->SetFont($fn,'B',13);
        $this->text($x, $y,"BOLETIN DE EXPEDICION");
        $x =105; $y = 16;
        $this->SetFont($fn,'',10);
        $this->text($x, $y,"BULLETIN D'EXPÉDITION");

        $x =105; $y = 22;
        $this->SetFont($fn,'',8);
        $this->text($x, $y,"N° de la(s) encomienda(s) (código de barras, si existe)");

        $x =105; $y = 25;
        $this->SetFont($fn,'',7);
        $this->text($x, $y,"N° du/des colis (code á barres, s’il existe)");

        $x =194; $y = 11;
        $this->SetFont($fn,'B',13);
        $this->text($x, $y,"CP 71");
        $x =191; $y = 16;
        $this->SetFont($fn,'',7);
        $this->text($x, $y,"(CP 2 anterior)");

        $topMargin = 39;
        $leftMargin = 3;
        $width  = 7;
        $height = 27;

        $this->SetXY($leftMargin, $topMargin);
        $this->SetFont($fn,'',9);
        $this->MultiCell(
        $width,   // ancho
        $height,  // alto
        "A",       // texto
        'BR',        // borde (0=sin, 1=todo, LRTB=específico)
        'L',      // alineación (L=izq, C=centro, R=dcha, J=justificado)
        false,    // relleno (true/false)
        0,        // salto de línea (0=derecha, 1=debajo, 2=arriba)
        '',       // pos X (''=auto)
        '',       // pos Y (''=auto)
        true,     // reseth (reinicia altura línea)
        0,        // stretch (0=normal, 1=forzar ancho, etc.)
        false,    // isHTML (true=interpreta HTML)
        true,     // autopadding (true recomendado)
        $height,  // maxh (altura máxima, 0=ilimitada)
        'T'       // valign (T=arriba, M=medio, B=abajo)
        );

        $widthCampo  = 95;
        $hTitulo     = 29;
        $x0 = 10; 
        $y0 = 37;

        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'BR',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );

        $x =10; $y = 39;
        $this->SetFont($fn,'',8);
        $this->text($x, $y,"Nombre y dirección del destinatario, incluido el país de destino");

        $x =10; $y = 42;
        $this->SetFont($fn,'',7);
        $this->text($x, $y,"Nom et adresse du destinataire, y compris le pays de destination");

        $widthCampo  = 103;
        $hTitulo     = 9;
        $x0 = 105; 
        $y0 = 39;

        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'BRT',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );

        $x =105; $y = 40;
        $this->SetFont($fn,'',8);
        $this->text($x, $y,"Valor declarado - en letras");

        $x =140; $y = 40.7;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"Valeur déclarée - en lettres");

        $widthCampo  = 5;
        $hTitulo     = 2;
        $x0 = 184; 
        $y0 = 39;


        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'L',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );
        $x =184; $y = 40;
        $this->SetFont($fn,'',8);
        $this->text($x, $y,"en cifras");

        $x =196; $y = 40.7;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"en chiffres");

        $widthCampo  = 103;
        $hTitulo     = 9;
        $x0 = 105; 
        $y0 = 48;

        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'BR',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );

        $x =105; $y = 48;
        $this->SetFont($fn,'',8);
        $this->text($x, $y,"Importe del reembolso -en letras");

        $x =146; $y = 48.8;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"Montant du remboursement - en lettres");

        $widthCampo  = 5;
        $hTitulo     = 2;
        $x0 = 184; 
        $y0 = 48;


        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'L',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );

        $x =184; $y = 48;
        $this->SetFont($fn,'',8);
        $this->text($x, $y,"en cifras");

        $x =196; $y = 48.7;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"en chiffres");

        $widthCampo  = 103;
        $hTitulo     = 9;
        $x0 = 105; 
        $y0 = 57;

        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'BR',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );

        $x =105; $y = 57;
        $this->SetFont($fn,'',8);
        $this->text($x, $y,"Cuenta coriente postal n°, centro de cheques");

        $x =163; $y = 57.7;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"Compte courant postal n°, centre de chèques");

        $widthCampo  = 47.5;
        $hTitulo     = 27;
        $x0 = 10; 
        $y0 = 66;

        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'RL',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );

        $x =10; $y = 66;
        $this->SetFont($fn,'',8);
        $this->text($x, $y,"Sello de la aduana");

        $x =35; $y = 66.7;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"Timbre de la douane");

        $widthCampo  = 47.5;
        $hTitulo     = 36;
        $x0 = 57.5; 
        $y0 = 66;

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

        $x =57.5; $y = 66;
        $this->SetFont($fn,'',8);
        $this->text($x, $y,"Oficina de cambio");

        $x =83; $y = 66.7;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"Bureau d´echange");

        $widthCampo  = 47.5;
        $hTitulo     = 9;
        $x0 = 10; 
        $y0 = 93;

        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'TBRL',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );

        $x =10; $y = 95;
        $this->SetFont($fn,'',8);
        $this->text($x, $y,"Derecho de aduana");

        $x =37; $y = 95.7;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"Droit de douane");

        $widthCampo  = 95;
        $hTitulo     = 9;
        $x0 = 10; 
        $y0 = 102;

        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'TBRL',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );

        $x =10; $y = 104;
        $this->SetFont($fn,'',8);
        $this->text($x, $y,"Categoría de encomienda");

        $x =45; $y = 104;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"Catégorie de cols");

        $widthCampo  = 95;
        $hTitulo     = 35;
        $x0 = 10; 
        $y0 = 111;

        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'BRL',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );

        $x =10; $y = 111;
        $this->SetFont($fn,'',8);
        $this->text($x, $y,"Instrucciones del expedidor en caso de no efectuarse la entrega");

        $x =10; $y = 114;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"Instructions de l´expéditeur en cas de nom-livraison");

        $x =10; $y = 118;
        $tamaño = 5;
        $this->Rect($x, $y, $tamaño, $tamaño);

        $x =15; $y = 118;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"Aviso de falta de entrega al expedidor");

        $x =15; $y = 120;
        $this->SetFont($fn,'',5);
        $this->text($x, $y,"Avis de non-livraison à l'expéditeur");

        $x =10; $y = 125;
        $tamaño = 5;
        $this->Rect($x, $y, $tamaño, $tamaño);

        $x =15; $y = 125;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"Devolver al expedidor despues de");
        $x =15; $y = 127;
        $this->SetFont($fn,'',5);
        $this->text($x, $y,"Retour à l'expéditeur après");

        $widthCampo  = 2;
        $hTitulo     = 2;
        $x0 = 50; 
        $y0 = 123.8;

        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'TL',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );
        $x =50; $y = 124;
        $this->SetFont($fn,'',5);
        $this->text($x, $y,"Días");
        $x =55; $y = 124;
        $this->SetFont($fn,'',5);
        $this->text($x, $y,"Jours");

        $x =62; $y = 118;
        $tamaño = 5;
        $this->Rect($x, $y, $tamaño, $tamaño);

        $x =67; $y = 118;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"Devolver inmediatamente al expedidor");

        $x =67; $y = 120;
        $this->SetFont($fn,'',5);
        $this->text($x, $y,"Renvayer immédiatement á");

        $x =67; $y = 122;
        $this->SetFont($fn,'',5);
        $this->text($x, $y,"l´expéditeur");

        $x =62; $y = 125;
        $tamaño = 5;
        $this->Rect($x, $y, $tamaño, $tamaño);


        $widthCampo  = 12;
        $hTitulo     = 2;
        $x0 = 50; 
        $y0 = 128;


        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'B',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );

        $x =67; $y = 125;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"Tratar como abandonada");

        $x =67; $y = 127;
        $this->SetFont($fn,'',5);
        $this->text($x, $y,"Traiter comme abandonné");

        $x =62; $y = 132;
        $tamaño = 5;
        $this->Rect($x, $y, $tamaño, $tamaño);

        $x =67; $y = 132;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"por via de");

        $x =67; $y = 134;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"superficie/S.A.L.");

        $x =67; $y = 136;
        $this->SetFont($fn,'',5);
        $this->text($x, $y,"par voie");

        $x =67; $y = 138;
        $this->SetFont($fn,'',5);
        $this->text($x, $y,"de surface/S.A.L.");

        $x =88; $y = 132;
        $tamaño = 5;
        $this->Rect($x, $y, $tamaño, $tamaño);

        $x =93; $y = 135;
        $this->SetFont($fn,'',5);
        $this->text($x, $y,"par avion");

        $x =50; $y = 130;
        $this->SetFont($fn,'',5);
        $this->text($x, $y,"Devolver/");

        $x =50; $y = 132;
        $this->SetFont($fn,'',5);
        $this->text($x, $y,"Reexpedir");

        $x =50; $y = 134;
        $this->SetFont($fn,'',5);
        $this->text($x, $y,"Renvoyer/");

        $x =50; $y = 136;
        $this->SetFont($fn,'',5);
        $this->text($x, $y,"Réexpédier");

        $x =10; $y = 132;
        $tamaño = 5;
        $this->Rect($x, $y, $tamaño, $tamaño);

        $x =15; $y = 132;
        $this->SetFont($fn,'',7);
        $this->text($x, $y,"Reexpedir al destinatario a la");
        $x =15; $y = 134;
        $this->SetFont($fn,'',7);
        $this->text($x, $y,"dirección abajo indicada");
        $x =15; $y = 136.5;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"Réexpédier au destinataire");
        $x =15; $y = 138;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"à l´adresse ci-dessous");

        $x =10; $y = 140;
        $this->SetFont($fn,'',7);
        $this->text($x, $y,"Dirección");

        $x =21; $y = 140;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"Adresse");

        $widthCampo  = 103;
        $hTitulo     = 27;
        $x0 = 105; 
        $y0 = 66;

        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'BR',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );

        $x =105; $y = 66;
        $this->SetFont($fn,'',8);
        $this->text($x, $y,"(Colocar las etiquetas oficiales, dado el caso)");

        $x =162; $y = 66.7;
        $this->SetFont($fn,'',5.7);
        $this->text($x, $y,"(Apposer les étiquettes oficielles, les cas échéant)");

        $widthCampo  = 51.5;
        $hTitulo     = 9;
        $x0 = 105; 
        $y0 = 93;

        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'BR',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );

        $x =105; $y = 93;
        $this->SetFont($fn,'',8);
        $this->text($x, $y,"Cantidad");

        $x =105; $y = 96;
        $this->SetFont($fn,'',8);
        $this->text($x, $y,"de");

        $x =105; $y = 99;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"Nombre de");

        $widthCampo  = 5;
        $hTitulo     = 2;
        $x0 = 120; 
        $y0 = 93;


        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'L',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );
        $x =120; $y = 93;
        $this->SetFont($fn,'',7);
        $this->text($x, $y,"encomien-");

        $x =120; $y = 96;
        $this->SetFont($fn,'',7);
        $this->text($x, $y,"das");

        $x =127; $y = 96;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"cols");

        $widthCampo  = 5;
        $hTitulo     = 2;
        $x0 = 134; 
        $y0 = 93;


        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'L',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );

        $x =134; $y = 93;
        $this->SetFont($fn,'',6.2);
        $this->text($x, $y,"certificados y facturas");

        $x =134; $y = 96;
        $this->SetFont($fn,'',6.2);
        $this->text($x, $y,"certificats et factures");

        $widthCampo  = 51.5;
        $hTitulo     = 9;
        $x0 = 105; 
        $y0 = 102;

        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'BR',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );

        $x =105; $y = 102;
        $this->SetFont($fn,'',8);
        $this->text($x, $y,"Valor declarado en DEG");

        $x =105; $y = 105;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"Valeur déclarée en DTS");

        $widthCampo  = 25.75;
        $hTitulo     = 9;
        $x0 = 105; 
        $y0 = 111;

        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'LBR',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );

        $widthCampo  = 51.5;
        $hTitulo     = 27;
        $x0 = 156.5; 
        $y0 = 93;

        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'BR',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );

        $x =156; $y = 93;
        $this->SetFont($fn,'',8);
        $this->text($x, $y,"Oficina de origen/Fecha de depósito");
        $x =156; $y = 96;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"Bureau d'origine/Date de dépôt");

        $widthCampo  = 25.75;
        $hTitulo     = 9;
        $x0 = 130.8; 
        $y0 = 111;

        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'BR',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );

        $x =105; $y = 111;
        $this->SetFont($fn,'',8);
        $this->text($x, $y,"Peso bruto total");

        $x =105; $y = 114;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"Poids brut total");

        $x =131; $y = 111;
        $this->SetFont($fn,'',8);
        $this->text($x, $y,"Tasas");

        $x =140; $y = 111;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"Taxes");

        $widthCampo  = 25.75;
        $hTitulo     = 9;
        $x0 = 105; 
        $y0 = 120;

        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'LBR',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );

        $x =105; $y = 120;
        $this->SetFont($fn,'',8);
        $this->text($x, $y,"Declaración del");

        $x =105; $y = 123;
        $this->SetFont($fn,'',8);
        $this->text($x, $y,"destinatario");

        $x =105; $y = 126;
        $this->SetFont($fn,'',5.8);
        $this->text($x, $y,"Déclaration du destinataire");

        $widthCampo  = 77.2;
        $hTitulo     = 9;
        $x0 = 130.8; 
        $y0 = 120;

        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'BR',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );

        $x =130.8; $y = 120;
        $this->SetFont($fn,'',6.5);
        $this->text($x, $y,"Recibí la encomienda descrita en este boletín");

        $x =130.8; $y = 122;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"J'ai reçu le colis décrit sur ce bulletin");

        $widthCampo  = 5;
        $hTitulo     = 2;
        $x0 = 130.8; 
        $y0 = 123;


        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'B',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );

        $x =179; $y = 120;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"Fecha y firma del destinatario");
        $x =179; $y = 122;
        $this->SetFont($fn,'',5);
        $this->text($x, $y,"Date et signature du destinataire");

        $widthCampo  = 103;
        $hTitulo     = 17;
        $x0 = 105; 
        $y0 = 129;

        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'LBR',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );

        $x =105; $y = 129;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"Certifico que este envío no contiene ningún objeto peligroso");

        $x =105; $y = 131.4;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"prohibido por la reglamentación postal. Acepto también pagar los");

        $x =105; $y = 133.5;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"gastos resultantes de la ejecución de las instrucciones impartidas");

        $x =105; $y = 135.6;
        $this->SetFont($fn,'',6);
        $this->text($x, $y,"aqui para el caso en que no pueda ser entregado");

        $x =170; $y = 129;
        $this->SetFont($fn,'',5);
        $this->text($x, $y,"Je certifie que cet envoi ne contient aucun");

        $x =170; $y = 131;
        $this->SetFont($fn,'',5);
        $this->text($x, $y,"object dangereus intendit per la reglementation");

        $x =170; $y = 133;
        $this->SetFont($fn,'',5);
        $this->text($x, $y,"postale. J´accepte aussi de payer les frais");

        $x =170; $y = 135;
        $this->SetFont($fn,'',5);
        $this->text($x, $y,"découlant de l’exécution des instructions");

        $x =170; $y = 137;
        $this->SetFont($fn,'',5);
        $this->text($x, $y,"données ci-contre en cas de non-livraison");

        $x =170; $y = 140;
        $this->SetFont($fn,'',5);
        $this->text($x, $y,"Date et signature de l’expéditeur");


        $widthCampo  = 5;
        $hTitulo     = 2;
        $x0 = 105; 
        $y0 = 139;


        $this->SetXY($x0, $y0);

        $this->Cell(
            $widthCampo,  
            $hTitulo,     
            '',           
            'T',        
            0,            
            'L',          
            false,        
            0,            
            0,            
            true,        
            'T',          
            'M'           
        );

        $x =105; $y = 139;
        $this->SetFont($fn,'',7);
        $this->text($x, $y,"Fecha y firma del expedidor");

        $this->StartTransform();
        $x =5 ; $y = 147;
        $this->Rotate(90, $x, $y);
        $this->SetFont($fn,'',7);
        $this->text($x, $y,"0109-01486");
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
class ImpresionRotuloIntern {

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
		$salidaPagina = 'L';
		$pdf = new MYPDF_ROTULO($salidaPagina);
		$margen = $pdf->getPageWidth() * .05;
		$pdf->SetMargins($margen, 30, $margen,true);
		$pdf->SetAutoPageBreak(TRUE, 0); //Parametro 0 remueve el margin bottom

		if ( (isset($datos)) && (isset($datos["agrupado"])) ) { 
			$pdf->setGroupPages($datos["agrupado"]);
		}
		$pdf->setPrintHeader(false);
		$pdf->setPrintFooter(true);
			
		if ( (isset($datos)) && (isset($datos["CRON_IMP_MASIVA_ROTULO"])) ) { 
			$pdf->setCRON_IMP_MASIVA_ROTULO($datos["CRON_IMP_MASIVA_ROTULO"]);
		}
		$pCRON_IMP_MASIVA_ROTULO = $pdf->getCRON_IMP_MASIVA_ROTULO();
		
	        $estructPIEs[0]["copias"] = 1;
			
            // dd($estructPIEs[0]["datos"], $estructPIEs[0]["detalles"]);
			//SETTERS
			$pdf->setDatos($estructPIEs[0]["datos"]); //Seteamos los datos de la OT
            $pdf->setDetalles($estructPIEs[0]["detalles"]);

			//IMPRESION
			$pdf->startPageGroup(); //Iniciamos el grupo
            $pdf->AddPage($salidaPagina);

            if($estructPIEs[0]["datos"]["TIPO_FORM"] == 'encomienda_internacional'){
                $pdf->addCn23Page('abajo');
                $pdf->addCn23Page('izqabajo');
                $pdf->AddPage($salidaPagina);
                $pdf->addCn23Page('abajo');
                $pdf->addCn23Page('izqabajo');
                $pdf->AddPage($salidaPagina);
                $pdf->addCP71('abajo');
                $pdf->addCP71('izqabajo');
                $pdf->AddPage($salidaPagina);
                $pdf->addContPage('arriba');
            }
		
		$tit = "ImpresionInternacional_" . date("dmY") . "_" . date("His");
		
		ob_start();
		$salida = "F";
		if ( (isset($datos)) && (isset($datos["salida"])) ) { 
			$salida = $datos["salida"]; 
		}
		if ($salida == "F"){
					$ruta = "../".$pdf_folder . "/" . $tit . '.pdf';
					$pdf->Output($ruta, $salida);
					return $tit;
		} else 	{
				$pdf->Output($tit . '.pdf', $salida);
				$this->out = ob_get_clean();
				}
	}
}
?>