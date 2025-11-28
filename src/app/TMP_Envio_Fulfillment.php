<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
class TMP_Envio_Fulfillment extends Model
{
    protected $table = 'TMP_ENVIOS_FULFILLMENT_MASIVOS';
    protected $fillable = [
        'USU_ID',
        'TOKEN',
        'TIPO_PRODUCTO',
        'SKU',
        'CANTIDAD',
        'ANCHO',
        'ALTO',
        'LARGO',
        'PESO_NETO',
        'VOLUMEN',
        'PRECIO',
        'PROVINCIA_DESTINO',
        'SUCURSAL_DESTINO',
        'LOCALIDAD_DESTINO',
        'CALLE_DESTINO',
        'ALTURA_DESTINO',
        'PISO',
        'DPTO',
        'CODPOSTAL_DESTINO',
        'DESTINO_NOMBRE',
        'DESTINO_EMAIL',
        'COD_AREA_CEL',
        'CEL',
        'TIPO_ENTREGA',
        'LOGISTICA',
        'NUMERO_ORDEN'
    ];
}
?>