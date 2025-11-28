<?php

namespace App\PDF;

require_once('../lib/tcpdf/config/lang/spa.php');
require_once('../lib/tcpdf/tcpdf.php');	

class PdfCn22 extends \TCPDF
{

    const PAGE_W = 210;  // mm
    const PAGE_H = 297;  // mm

    public function __construct()
    {
        parent::__construct('L', 'mm', [self::PAGE_W, self::PAGE_H], true, 'UTF-8', false);
        $this->setPrintHeader(false);
        $this->setPrintFooter(false);
        $this->SetAutoPageBreak(false, 0);
        $this->SetMargins(0,0,0); 
        $this->SetFont('helvetica', '', 9);
    }

    public function render(array $d, $pos = 'arriba'): void
    {
        $this->setPrintHeader(false);
        $this->setPrintFooter(false);
        $this->SetAutoPageBreak(false, 0);
        $this->SetMargins(0,0,0);
        $this->AddPage('L', [self::PAGE_W, self::PAGE_H]);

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

        $categoria = strtolower((string)$get('categoria_paquete',''));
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

        $this->SetXY($col2X+2, $bodyY);
        $this->MultiCell($col2W-2, 0, $get('PESO_PROD'), 0, 'L', false, 0);

        $this->SetXY($col3X+2, $bodyY);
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
        $this->MultiCell($col2W-2, 0, $this->fmtPeso($pesoTotal, 3), 0, 'L', false, 0);

        $this->SetXY($col1X + $col1W + $col2W + 1, $totY);
        $this->MultiCell($col3W-2, 0, $num($valorTotal, 2), 0, 'L', false, 1);

        $miniY = 83;
        $pais = $get('PAIS_ORIG');

        $this->SetFont('helvetica','B',6);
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

private function fmtPeso($valor, int $maxDec = 3): string
{
    if ($valor === null || $valor === '') return '';
    $v = (float) $valor;

    $str = number_format($v, $maxDec, ',', '');

    $str = rtrim(rtrim($str, '0'), ',');

    return $str;
}



}