<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablece tu contraseña</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #eaf1f7;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #eaf1f7; padding: 40px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <tr>
                        <td style="background: linear-gradient(135deg, #0877b2, #076595); padding: 30px; text-align: center;">
                            {{-- PNG y dirección completa: muchos programas de correo no muestran SVG ni rutas relativas. --}}
                            <img src="{{ rtrim(config('app.url'), '/') }}/images/brand/icon-192.png" alt="Logo de Tendejón Azael" width="72" height="72" style="display: block; margin: 0 auto 16px; border: 3px solid #ffffff; border-radius: 16px;">
                            <h1 style="color: #ffffff; margin: 0; font-size: 24px; font-weight: 700;">Tendejón Azael</h1>
                            <p style="color: rgba(255,255,255,0.85); margin: 8px 0 0; font-size: 13px; letter-spacing: 0.5px;">Recuperación de contraseña</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 40px 30px;">
                            <h2 style="color: #1c3048; margin: 0 0 16px; font-size: 20px;">Hola, {{ $user->name }}</h2>
                            <p style="color: #475c70; font-size: 15px; line-height: 1.6; margin: 0 0 24px;">
                                Recibimos una solicitud para restablecer tu contraseña. Usa este botón para elegir una nueva:
                            </p>
                            <p style="text-align: center; margin: 0 0 24px;">
                                <a href="{{ $url }}" style="display: inline-block; background-color: #0877b2; color: #ffffff; text-decoration: none; font-weight: bold; padding: 14px 28px; border-radius: 8px;">Restablecer contraseña</a>
                            </p>
                            <p style="color: #475c70; font-size: 15px; line-height: 1.6; margin: 0 0 16px;">
                                El enlace vence en {{ $minutes }} minutos y solo funciona una vez. Si el botón no abre, copia esta dirección en tu navegador:<br>
                                <span style="word-break: break-all; color: #0877b2;">{{ $url }}</span>
                            </p>
                            <p style="color: #62798f; font-size: 13px; line-height: 1.6; margin: 0;">
                                Si no lo solicitaste, ignora este correo. Tu contraseña no cambia.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color: #f5f9fc; padding: 20px 30px; text-align: center; border-top: 1px solid #d8e3ec;">
                            <p style="color: #8aa1b5; font-size: 12px; margin: 0;">
                                &copy; {{ date('Y') }} Tendejón Azael. Todos los derechos reservados.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
