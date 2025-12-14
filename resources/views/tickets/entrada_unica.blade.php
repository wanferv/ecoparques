<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket de Entrada - {{ $reserva->codigo_unico_reserva }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
            color: #333;
        }
        .ticket-container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            background-color: #fff;
            border: 2px dashed #0056b3;
            padding: 30px;
            box-sizing: border-box;
            border-radius: 10px;
            text-align: center;
        }
        .header {
            border-bottom: 2px solid #eee;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #0056b3;
            font-size: 24px;
            margin: 0;
        }
        .header h2 {
            font-size: 18px;
            color: #555;
            margin: 5px 0 0;
        }
        .info-section {
            text-align: left;
            margin-bottom: 20px;
        }
        .info-section p {
            margin: 5px 0;
            font-size: 14px;
        }
        .info-section strong {
            color: #0056b3;
        }
        .qr-code {
            margin: 20px 0;
        }
        .qr-code img {
            display: block;
            margin: 0 auto;
            width: 150px;
            height: 150px;
        }
        .footer {
            border-top: 2px solid #eee;
            padding-top: 15px;
            margin-top: 20px;
        }
        .footer p {
            font-size: 12px;
            color: #888;
        }
    </style>
</head>
<body>

<div class="ticket-container">
    <div class="header">
        <h1>Ecoparque {{ $reserva->ecoparque->name }}</h1>
        <h2>Ticket de Entrada Única</h2>
    </div>


    <div class="info-section">
        <p><strong>CÓDIGO DE RESERVA:</strong> {{ $reserva->codigo_unico_reserva }}</p>
        @if(!empty($reserva->codigo_grupo_reserva))
            <p><strong>CÓDIGO DE GRUPO:</strong> {{ $reserva->codigo_grupo_reserva }}</p>
        @endif
        <p><strong>PERSONA:</strong> {{ $reserva->persona->nombre }}</p>
        <p><strong>IDENTIFICACIÓN:</strong> {{ $reserva->persona->numero_identificacion }}</p>
        <p><strong>FECHA:</strong> {{ \Carbon\Carbon::parse($reserva->fecha)->locale('es')->isoFormat('dddd D [de] MMMM [de] YYYY') }}</p>
        <p><strong>HORARIO:</strong> {{ $reserva->horario->horario  }} </p>
        @if($reserva->ecoparque && $reserva->ecoparque->habilita_pagos)
            @if($reserva->id_estado_reserva == 1)
                <div style="background:#fff3cd; color:#856404; border:1px solid #ffeeba; border-radius:6px; padding:8px 12px; margin:10px 0; font-size:15px;">
                    <b>Este ticket requiere pago.</b> Por favor, realiza el pago para validar tu ingreso.
                </div>
            @elseif($reserva->id_estado_reserva == 3)
                <div style="background:#d4edda; color:#155724; border:1px solid #c3e6cb; border-radius:6px; padding:8px 12px; margin:10px 0; font-size:15px;">
                    <b>Ticket pagado.</b> ¡Gracias por tu pago! Presenta este ticket en el ingreso.
                </div>
            @else
                <div style="background:#e2e3e5; color:#383d41; border:1px solid #d6d8db; border-radius:6px; padding:8px 12px; margin:10px 0; font-size:15px;">
                    Estado de pago: <b>{{ $reserva->estadoReserva->nombre ?? 'Desconocido' }}</b>
                </div>
            @endif
        @endif
    </div>

    <div class="qr-code">
        <img src="data:image/svg+xml;base64,{{ $qrCode }}" alt="Código QR">
    </div>

    <div class="footer">
        <p>¡Presenta este código en la entrada para tu ingreso!</p>
        <p>Gracias por visitar el Ecoparque.</p>
    </div>
</div>

</body>
</html>