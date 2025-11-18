<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte de Ventas</title>
</head>
<body>
    <h1>Reporte de Ventas</h1>
    <p>Período: {{ $fechaInicio }} - {{ $fechaFin }}</p>
    
    <h2>Resumen</h2>
    <p>Total Ventas: ${{ number_format($totales['total_ventas'], 2) }}</p>
    <p>Cantidad Facturas: {{ $totales['cantidad_facturas'] }}</p>
    
    <h2>Detalle de Facturas</h2>
    <table border="1" style="width:100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($facturas as $factura)
            <tr>
                <td>{{ $factura->id }}</td>
                <td>{{ \Carbon\Carbon::parse($factura->fecha_emision)->format('d/m/Y') }}</td>
                <td>{{ $factura->reserva->cliente->nombre ?? 'N/A' }}</td>
                <td>${{ number_format($factura->total, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>