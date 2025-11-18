<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte de Ocupación</title>
</head>
<body>
    <h1>Reporte de Ocupación</h1>
    <p>Período: {{ $fechaInicio }} - {{ $fechaFin }}</p>
    
    <h2>Resumen</h2>
    <p>Total Reservas: {{ $estadisticas['total_reservas'] }}</p>
    <p>Ingreso Total: ${{ number_format($estadisticas['ingreso_total'], 2) }}</p>
    
    <h2>Detalle de Reservas</h2>
    <table border="1" style="width:100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Fecha Inicio</th>
                <th>Fecha Fin</th>
                <th>Cliente</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reservas as $reserva)
            <tr>
                <td>{{ $reserva->id }}</td>
                <td>{{ \Carbon\Carbon::parse($reserva->fecha_inicio)->format('d/m/Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($reserva->fecha_fin)->format('d/m/Y') }}</td>
                <td>{{ $reserva->cliente->nombre ?? 'N/A' }}</td>
                <td>${{ number_format($reserva->total, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>