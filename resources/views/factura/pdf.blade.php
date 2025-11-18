<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura #{{ $factura->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; margin: 30px; font-size: 12px; color: #333; }
        h1, h2, h3 { text-align: center; margin: 0; }
        h1 { font-size: 20px; margin-bottom: 5px; }
        h2 { font-size: 16px; margin-bottom: 15px; }
        h3 { font-size: 14px; margin-top: 20px; margin-bottom: 5px; }
        p { margin: 2px 0; }
        .section { margin-top: 20px; border-bottom: 1px solid #eee; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 11px; }
        th { background-color: #f8f8f8; }
        .totales { text-align: right; margin-top: 10px; font-size: 13px; }
        .firma { margin-top: 40px; text-align: center; font-size: 11px; color: #555; }
        .label { font-weight: 600; color: #222; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        /* Eliminamos las clases de status con colores */
    </style>
</head>
<body>
    @php
        use Carbon\Carbon;

        // Forzar locale español
        Carbon::setLocale('es');
        // Intentar setlocale en el servidor
        setlocale(LC_TIME, 'es_ES.UTF-8', 'es_ES', 'Spanish_Spain', 'es_CO.UTF-8', 'es_CO', 'es');

        // Formatear fecha de emisión
        $fechaFormateada = null;
        if (!empty($factura->fecha_emision)) {
            try {
                $fechaFormateada = Carbon::parse($factura->fecha_emision)->translatedFormat('j \\d\\e F \\d\\e Y');
            } catch (\Exception $e) {
                $fechaFormateada = $factura->fecha_emision;
            }
        }

        // Helper formateo de moneda
        $fmt = function($n){
            return number_format((float)$n, 0, ',', '.');
        };

        // Obtener datos de la reserva
        $reserva = $factura->reserva ?? null;
    @endphp

    <h1>Factura de Hospedaje</h1>
    <h2>#{{ $factura->id }}</h2>

    <div class="section">
        <p><span class="label">Fecha de Emisión:</span> {{ $fechaFormateada ?? 'No registrada' }}</p>
        <p><span class="label">Estado:</span> {{ ucfirst($factura->estado) }}</p>
    </div>

    <div class="section">
        <h3>Hotel Perez</h3>
        <p><span class="label">Razón social:</span> HOTEL PEREZ S.A.S.</p>
        <p><span class="label">NIT:</span> 900.123.456-7</p>
        <p><span class="label">Dirección:</span> Calle 100 #15-30, Centro, Ciudad</p>
        <p><span class="label">Teléfono:</span> +57 1 234 5678</p>
        <p><span class="label">Email:</span> info@hotelperez.com</p>
    </div>

    <div class="section">
        <h3>Información de la Reserva</h3>
        <p><span class="label">Número de Reserva:</span> #{{ $factura->reserva_id }}</p>
        @if($reserva)
            <p><span class="label">Cliente:</span> {{ $reserva->cliente->nombre ?? 'No especificado' }}</p>
            <p><span class="label">Documento:</span> {{ $reserva->cliente->documento ?? 'No especificado' }}</p>
            <p><span class="label">Período de estadía:</span> 
                @if($reserva->fecha_entrada && $reserva->fecha_salida)
                    {{ Carbon::parse($reserva->fecha_entrada)->format('d/m/Y') }} - 
                    {{ Carbon::parse($reserva->fecha_salida)->format('d/m/Y') }}
                @else
                    No especificado
                @endif
            </p>
        @else
            <p><span class="label">Información de reserva:</span> No disponible</p>
        @endif
    </div>

    <div class="section">
        <h3>Detalle de los Servicios</h3>
        <table>
            <thead>
                <tr>
                    <th>Descripción</th>
                    <th style="width:120px; text-align:right">Subtotal</th>
                    <th style="width:120px; text-align:right">Impuestos</th>
                    <th style="width:120px; text-align:right">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        Servicios de hospedaje - Reserva #{{ $factura->reserva_id }}
                        @if($reserva && $reserva->habitacion)
                            <br><small>Habitación: {{ $reserva->habitacion->numero ?? '' }} - {{ $reserva->habitacion->tipo ?? '' }}</small>
                        @endif
                    </td>
                    <td style="text-align:right">${{ $fmt($factura->subtotal) }}</td>
                    <td style="text-align:right">${{ $fmt($factura->impuestos) }}</td>
                    <td style="text-align:right">${{ $fmt($factura->total) }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="totales">
        <p>Subtotal: <strong>${{ $fmt($factura->subtotal) }}</strong></p>
        <p>IVA (19%): <strong>${{ $fmt($factura->impuestos) }}</strong></p>
        <p style="font-size:15px"><strong>Total: ${{ $fmt($factura->total) }}</strong></p>
    </div>

    <div class="section">
        <h3>Información de Pago</h3>
        <p><span class="label">Método de Pago:</span> {{ ucfirst(str_replace('_', ' ', $factura->metodo_pago)) }}</p>
        <p><span class="label">Fecha de Generación:</span> {{ now()->translatedFormat('j \\d\\e F \\d\\e Y \\a \\l\\a\\s g:i A') }}</p>
    </div>

    <div class="firma">
        <p><strong>Firma Digital:</strong> HOTEL PEREZ S.A.S.</p>
        <p><strong>Este documento es una factura generada automáticamente</strong></p>
        <p>Para cualquier consulta, contacte con nuestro servicio al cliente</p>
        <p>Teléfono: +57 1 234 5678 | Email: info@hotelperez.com</p>
    </div>
</body>
</html>