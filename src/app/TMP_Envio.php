<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
class TMP_Envio extends Model
{
   protected $table = 'TMP_ENVIOS_MASIVOS';
   public $fillable = ['USU_ID','TOKEN','LARGO','ANCHO','ESPESOR','PESO','DOMICILIO_ORIGEN','DOMICILIO_DESTINO','SUCU_ORIGEN','SUCU_DESTINO','ERROR','MSG_ERROR','FILA','CP_ORIGEN','CP_DESTINO','PISO_DESTINO','DEPTO_DESTINO','COD_AREA_DESTINO','TELEFONO_DESTINO','CELULAR_DESTINO'];
}
?>