<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte de Clientes</title>
</head>
<body>
    <h1>Reporte de Clientes</h1>
    <p>Período: {{ $fechaInicio }} - {{ $fechaFin }}</p>
    
    <h2>Resumen</h2>
    <p>Total Clientes: {{ $estadisticas['total_clientes'] }}</p>
    <p>Clientes con Reservas: {{ $estadisticas['clientes_con_reservas'] }}</p>
    
    <h2>Lista de Clientes</h2>
    <table border="1" style="width:100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Reservas</th>
            </tr>
        </thead>
        <tbody>
            @foreach($clientes as $cliente)
            <tr>
                <td>{{ $cliente->id }}</td>
                <td>{{ $cliente->nombre }}</td>
                <td>{{ $cliente->email }}</td>
                <td>{{ $cliente->reservas->count() }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>