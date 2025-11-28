<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Solicitud de Baja</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body style="font-family: Arial, Helvetica, sans-serif; color:#111; line-height:1.45;">
  <h2 style="margin:0 0 12px 0;">Solicitud de Baja</h2>

  <p style="margin:0 0 8px 0;">
    <strong>Número de trámite:</strong> {{ $msg['numero'] ?? 'N/D' }}
  </p>
  <p style="margin:0 0 8px 0;">
    <strong>Fecha/Hora:</strong> {{ $msg['fecha_hora'] ?? 'N/D' }}
  </p>
  <p style="margin:0 0 8px 0;">
    <strong>IP:</strong> {{ $msg['ip'] ?? 'N/D' }}
  </p>
  <p style="margin:0 0 16px 0;">
    <strong>User-Agent:</strong> {{ $msg['ua'] ?? 'N/D' }}
  </p>

  <hr style="border:0;border-top:1px solid #e5e7eb; margin:16px 0">

  <p style="color:#6b7280; margin:0;">
    Correo automático — no responder.
  </p>
</body>
</html>
