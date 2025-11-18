<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte Contable</title>
</head>
<body>
    <h1>Reporte Contable</h1>
    <p>Período: {{ $fechaInicio }} - {{ $fechaFin }}</p>
    
    <h2>Resumen</h2>
    <p>Total Debe: ${{ number_format($totales['debe'], 2) }}</p>
    <p>Total Haber: ${{ number_format($totales['haber'], 2) }}</p>
    <p>Diferencia: ${{ number_format($totales['debe'] - $totales['haber'], 2) }}</p>
    
    <h2>Registros Contables</h2>
    <table border="1" style="width:100%">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Cuenta</th>
                <th>Descripción</th>
                <th>Tipo</th>
                <th>Monto</th>
            </tr>
        </thead>
        <tbody>
            @foreach($registros as $registro)
            <tr>
                <td>{{ \Carbon\Carbon::parse($registro->fecha)->format('d/m/Y') }}</td>
                <td>{{ $registro->cuenta }}</td>
                <td>{{ $registro->descripcion }}</td>
                <td>{{ ucfirst($registro->tipo) }}</td>
                <td>${{ number_format($registro->monto, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>s