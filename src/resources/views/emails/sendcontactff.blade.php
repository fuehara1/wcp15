<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta content="text/html; charset=UTF-8" http-equiv="content-type">
    <style type="text/css">
        #contenedorMail { background-repeat: no-repeat; margin: 0 auto; width: 671px; }
        #contenedor { text-align: center; font-family: "Arial", "Helvetica", "sans-serif"; }
        body { font-family: "Arial", "Helvetica", "sans-serif"; background-color: #ffffff; color: #555555; }
        p { margin: 6px 0; font-size: 16px; }
        h2 { color: #254888; margin-bottom: 10px; font-size: 20px; }
        a { color: #254888; text-decoration: none; font-weight: bold; }
    </style>
    <title>Solicitud de reclamo</title>
</head>
<body>
    <div id="contenedor">
        <div id="contenedorMail" style="text-align: center;">
            <div style="text-align: left; background-color: #ffcf17; height: 67px; border: #ffcf17 solid;">
                <img style="width: 115px; height: 30px; margin-left: 11px; margin-top: 19px;" alt="Correo Argentino" src="{{ url('/img/logo-correo-argentino-email.png?v2') }}">
            </div>

            <div style="text-align: center; margin-top: 60px; color: #254888; font-size: 32px; font-weight: bold;">
                Solicitud de reclamo
            </div>

            <div style="margin-top: 10px; font-size: 18px; color: #555555;">
                Este usuario ha enviado una solicitud de reclamo a través del portal web.
            </div>

            <div style="text-align: left; margin: 40px auto 0 auto; width: 80%; font-size: 16px;">
                <h2>Datos del remitente</h2>
                <p>Correo electr&oacute;nico: {{ $hash['email'] }}</p>
                <p>Tel&eacute;fono: {{ $hash['telefono'] }}</p>
                <p>Direcci&oacute;n: {{ $hash['calle'] }}</p>
                <p>Localidad: {{ $hash['localidad'] }}</p>
                <p>C&oacute;digo postal: {{ $hash['cp'] }}</p>
                <p>Provincia: {{ $hash['provincia'] }}</p>
                <p>Tipo de documento: {{ $hash['tipo_documento'] }}</p>
                <p>Documento: {{ $hash['documento'] }}</p>
                <p>Asunto: {{ $hash['asunto'] }}</p>
                 @if (!empty($hash['sku']))
                    <p>SKU: {{ $hash['sku'] }}</p>
                @endif
                <p>N&uacute;mero de cliente: {{ $hash['nrocliente'] }}</p>

                @if($hash['asunto'] == 'NOVSTOCK')
                    <p>Fecha y hora de consulta: {{ $hash['fecha_hora_consulta'] }}</p>
                    <p>M&oacute;dulo/canal: {{ $hash['canal_modulo'] }}</p>
                    <p>Mensaje de error: {{ $hash['msgerror'] }}</p>
                @elseif($hash['asunto'] == 'DIFFSTOCK')
                    <p>Cantidad en sistema: {{ $hash['cantidad_sistema'] }}</p>
                    <p>Cantidad declarada: {{ $hash['cantidad_declarada'] }}</p>
                    <p>Diferencia absoluta: {{ $hash['diferencia_absoluta'] }}</p>
                    <p>Diferencia porcentual: {{ $hash['diferencia_porcentual'] }}%</p>
                    @if(!empty($hash['descripcion_adicional']))
                        <p>Descripci&oacute;n adicional: {{ $hash['descripcion_adicional'] }}</p>
                    @endif
                    <p>Fecha de comparaci&oacute;n: {{ $hash['fecha_comparacion'] }}</p>

                @elseif($hash['asunto'] == 'INCOCARGPED')
                    <p>Fecha y hora de consulta: {{ $hash['fecha_hora_consulta'] }}</p>
                    <p>M&oacute;dulo/canal: {{ $hash['canal_modulo'] }}</p>
                    <p>Mensaje de error: {{ $hash['descripcion_error'] }}</p>
                    
                    @if(!empty($hash['categoria_error']))
                        <p>Categoria de error: {{ $hash['categoria_error'] }}</p>
                    @endif
                    @if(!empty($hash['nombre_archivo']))
                        <p>Nombre del archivo / referencia: {{ $hash['nombre_archivo'] }}</p>
                    @endif

                    @if(!empty($hash['mensaje_error']))
                        <p>Mensaje de error recibido: {{ $hash['mensaje_error'] }}</p>
                    @endif

                    @if(!empty($hash['sku']))
                        <p>SKU: {{ $hash['sku'] }}</p>
                    @endif

                @elseif($hash['asunto'] == 'DEMARMENV')
                    <p>N° TN (tracking) o ID cliente: {{ $hash['nrocliente_tn'] }}</p>
                    <p>Fecha y hora del pedido: {{ $hash['fecha_pedido'] }}</p>
                      
                    @if(!empty($hash['fecha_despacho']))
                        <p>Fecha y hora del despacho: {{ $hash['fecha_despacho'] }}</p>
                    @endif
                    @if(!empty($hash['fecha_armado_real']))
                        <p>Fecha y hora del armado real : {{ $hash['fecha_armado_real'] }}</p>
                    @endif

                    @if(!empty($hash['severidad']))
                        <p>Severidad: {{ $hash['severidad'] }}</p>
                    @endif

                    @if(!empty($hash['demora_calculada']))
                        <p>Demora calculada: {{ $hash['demora_calculada'] }}</p>
                    @endif

                    @if(!empty($hash['motivo_demora']))
                        <p>Motivo demora: {{ $hash['motivo_demora'] }}</p>
                    @endif
                @elseif($hash['asunto'] == 'DIFFARMENVI')
                    <p>Cantidad en sistema: {{ $hash['cantidad_sistema'] }}</p>
                    <p>Cantidad declarada: {{ $hash['cantidad_declarada'] }}</p>
                    <p>Diferencia absoluta: {{ $hash['diferencia_absoluta'] }}</p>
                    <p>Diferencia porcentual: {{ $hash['diferencia_porcentual'] }}%</p>
                    @if(!empty($hash['descripcion_adicional']))
                        <p>Descripci&oacute;n adicional: {{ $hash['descripcion_adicional'] }}</p>
                    @endif
                     @if(!empty($hash['fecha_comparacion']))
                        <p>Fecha de envio: {{ $hash['fecha_comparacion'] }}</p>
                    @endif
                    @if(!empty($hash['severidad']))
                        <p>Severidad: {{ $hash['severidad'] }}</p>
                    @endif

                @endif

            </div>

            <div style="margin-top: 40px; font-size: 14px; color: #777;">
                Enviado desde <a href="{{ url('/contacto') }}" title="wcp">Web Portal Customer / Form de contacto</a>
            </div>
        </div>
    </div>
</body>
</html>