<?php
namespace App;

use Illuminate\Database\Eloquent\Model;

class Imposicion extends Model
{
   static public function remitente(int $usu_id, string $razon_social = null) {

      $domicilio_remitente = Domicilios::domicilio($usu_id, 'remitente');

      if($domicilio_remitente){
         return array( 
            "razonSocial" => $razon_social ?: $domicilio_remitente->RAZONSOCIAL,
            "domicilio" => "",
            "calle" => $domicilio_remitente->CALLE,
            "altura" => $domicilio_remitente->ALTURA != '' ? $domicilio_remitente->ALTURA : '0',
            "localidad" => $domicilio_remitente->LOCALIDAD,
            "codigoProvincia" => $domicilio_remitente->PROVINCIA,
            "piso" => $domicilio_remitente->PISO,
            "codDeAreaTelefonico" => $domicilio_remitente->COD_AREA_TELEFONO,
            "telefono" => $domicilio_remitente->TELEFONO,
            "celular" => $domicilio_remitente->CELULAR,
            "mail" => $domicilio_remitente->EMAIL,
            "observacionesDelDomicilio" => $domicilio_remitente->OBSERVACIONES,
            "departamento" => $domicilio_remitente->DEPARTAMENTO,
            "cpremitente" => $domicilio_remitente->CP
         );
      }

      $datos_adicionales = DatosAdicionales::datosAdicionales($usu_id);

      if($datos_adicionales) {
         return array( 
            "razonSocial" => $razon_social ?: ($datos_adicionales->NOMBRE . ' ' . $datos_adicionales->APELLIDO),
            "domicilio" => "",
            "calle" => $datos_adicionales->CALLE,
            "altura" => $datos_adicionales->ALTURA != '' ? $datos_adicionales->ALTURA : '0',
            "localidad" => $datos_adicionales->LOCALIDAD,
            "codigoProvincia" => $datos_adicionales->PROVINCIA,
            "piso" => $datos_adicionales->PISO,
            "codDeAreaTelefonico" => "",
            "telefono" => $datos_adicionales->TELEFONO,
            "celular" => "",
            "mail" => $datos_adicionales->EMAIL,
            "observacionesDelDomicilio" => $datos_adicionales->OBS_AGENTE,
            "departamento" => $datos_adicionales->DEPARTAMENTO,
            "cpremitente" => $datos_adicionales->CP
         );
      }
   }
}

?>
