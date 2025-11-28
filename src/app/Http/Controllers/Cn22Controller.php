<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\PDF\PdfCn22;
use Illuminate\Support\Facades\Storage;
/**
 * @description Clase para la impresion de pdf CN22
 * @autor RP
 * @version 1.0.0
 * @since 2025-08-26
 * @modifications
 *
 *
 */
//PDF CLASS//////////////////////////////////////////////////////////////////////////////////////

class Cn22Controller extends Controller{
    public function generate(Request $request){
        $d = [
        'nombre_origen'       => $request->input('nombre_origen'),
        'empresa_origen'      => $request->input('empresa_origen'),
        'direccion_origen'    => $request->input('direccion_origen'),
        'telefono_origen'     => $request->input('telefono_origen'),
        'codigo_postal_origen'=> $request->input('codigo_postal_origen'),
        'ciudad_origen'       => $request->input('ciudad_origen'),

        'nombre_destino'        => $request->input('nombre_destino'),
        'razon_social_destino'  => $request->input('razon_social_destino'),
        'direccion_destino'     => $request->input('direccion_destino'),
        'telefono_destino'      => $request->input('telefono_destino'),
        'codigo_postal_destino' => $request->input('codigo_postal_destino'),
        'ciudad_destino'        => $request->input('ciudad_destino'),

        'peso_paquete'        => (float) $request->input('peso_paquete'),
        'medidas_paquete'     => $request->input('medidas_paquete'),
        'valor_paquete'       => (float) $request->input('valor_paquete'),
        'valor_letra_paquete' => $request->input('valor_letra_paquete'),
        'contenido_paquete'   => $request->input('contenido_paquete'),
        'detalle_paquete'     => $request->input('detalle_paquete'),
        'cantidad_paquete'    => (int) $request->input('cantidad_paquete'),
        'categoria_paquete'   => $request->input('categoria_paquete'),
        'observaciones_paquete'=> $request->input('observaciones_paquete'),
        ];

        $pdf = new PdfCn22();
        $pdf->addContPage();

        $bin = $pdf->Output('cn22.pdf', 'S');

        return response($bin, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="cn22.pdf"',
        ]);
    }

    public function demo(Request $request)
    {
        
        $d = [
            'tt' => 'RT123456789AR',
            'descripcion' => 'Remera 100% algodón',
            'cantidad' => 2,
            'peso' => 0.45,
            'valor' => 25.00,
            'checked_muestra' => true,
            'tracking_url' => 'RT123456789AR',
            'hs_code' => '6109.10',
            'pais_origen' => 'AR',
            'peso_total' => 0.45,
            'valor_total' => 25.00,
        ];

        $pdf = new PdfCn22();
        $pdf->render($d);
        $bin = $pdf->Output('cn22.pdf', 'S');
        Storage::put('debug_cn22.pdf', $bin);

        return response($bin, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="cn22.pdf"',
        ]);
    }
}