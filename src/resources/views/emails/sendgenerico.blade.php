<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta content="text/html; charset=UTF-8" http-equiv="content-type">
    <style type="text/css">
        #asdf {
            background-repeat: no-repeat;
            margin-top: 0px;
            margin-right: auto;
            margin-bottom: 0px;
            margin-left: auto;
            width: 671px;
        }

        #contenedor {
            text-align: center;
        }

        body {
            font-family: "Arial", "Helvetica", "sans-serif";
        }
    </style>
    <title>Punto Correo</title>
</head>

<body>
    <div id="contenedor" style="  text-align: center; font-family: 'Arial', 'Helvetica', 'sans-serif';">
        <div id="asdf"
            style="background-repeat: no-repeat;  margin-top: 0px;  margin-right: auto;  margin-bottom: 0px;  margin-left: auto;  width: 671px;text-align: center; height: 620px; ">
            <div style="text-align: left; background-color: #ffcf17; height: 67px; border: 1px solid #ffcf17;">
                <img style="width: 115px; height: 30px; margin-left: 11px; margin-top: 19px;" alt=""
                    src="{{ url('/img/logo-correo-argentino-email.png?v2') }}">
            </div>

            <div
                style="margin-top: 7px; font-size: 18px; color: #555555;font-family: 'Arial', 'Helvetica', 'sans-serif';">
                Solicitud de Punto Correo <!-- en 24/48hs. kb-132 change por a la brevedad -->
                <p style="font-size:0.8em;">

                <table>
                    <tr>
                        <td style="text-align: left">
                            Razón Social / Nombre y Apellido:
                        </td>
                        <td>
                            {{ $name }}
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left">
                            CUIL/CUIT:
                        </td>
                        <td>
                            {{ $cuit }}
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left">
                            Correo electr&oacute;nico:
                        </td>
                        <td>
                            {{ $email }}
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left">
                            Cod. Area:
                        </td>
                        <td>
                            {{ $codigo_area_celular }}
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left">
                            Tel&eacute;fono:
                        </td>
                        <td>
                            {{ $celular }}
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left">
                            Calle:
                        </td>
                        <td>
                            {{ $calle }}
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left">
                            Altura:
                        </td>
                        <td>
                            {{ $altura }}
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left">
                            Localidad:
                        </td>
                        <td>
                            {{ $localidad }}
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left">
                            Provincia:
                        </td>
                        <td>
                            {{ $provincia }}
                        </td>
                    </tr>

                </table>



            </div>

            <br>
            <p><b>Enviado autom&aacute;ticamente desde MiCorreo</b></p>
            <div style="margin-top: 71px;"><img alt="" src="{{ url('/img/ilustracionmail.jpeg') }}"></div>
            <br>
        </div>
    </div>
</body>

</html>
