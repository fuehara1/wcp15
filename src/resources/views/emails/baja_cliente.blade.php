<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Trámite de baja en curso</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body style="font-family: Arial, Helvetica, sans-serif; color:#111; line-height:1.45;">
    <p style="margin:0 0 12px 0;">
        Hola{{ isset($user) && $user ? ' ' . $user : '' }},
    </p>

    <p style="margin:0 0 12px 0;">
        Recibimos tu solicitud de <strong>BAJA</strong> y ya se encuentra <strong>en curso</strong>.
    </p>

    <p style="margin:0 0 16px 0;">
        <strong>Número de gestión:</strong> {{ $msg['numero'] ?? 'N/D' }}
    </p>

    <p style="margin:0 0 16px 0;">
        Conservá este número para seguimiento. Si no iniciaste esta gestión, respondé este correo o contactanos por los
        canales habituales.
    </p>

    <p style="margin:0;">
        Gracias,<br>
        <em>Equipo MiCorreo</em>
    </p>
</body>

</html>