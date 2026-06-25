<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CREDITOS PINCHICHA</title>
</head>
<body>
    <h1>Reporte Financiero - Inversiones Pichincha</h1>

<table border="1">
    <tr><th>Nombre</th><th>Valor Cuota</th><th>Total a Pagar</th></tr>
    @foreach($resultados as $r)
    <tr>
        <td>{{ $r['nombre'] }}</td>
        <td>${{ number_format($r['cuota'], 2) }}</td>
        <td>${{ number_format($r['total'], 2) }}</td>
    </tr>
    @endforeach
</table>

<h3>Resumen Ejecutivo</h3>
<ul>
    <li>Total Vivienda: {{ $contadores[1] }}</li>
    <li>Total Estudios: {{ $contadores[2] }}</li>
    <li>Total Vehículo: {{ $contadores[3] }}</li>
    <li>Total Viaje: {{ $contadores[4] }}</li>
    <li>Total Intereses Generados: ${{ number_format($totalIntereses, 2) }}</li>
    <li>Total Créditos Aprobados: {{ $totalCreditos }}</li>
</ul>
    
</body>
</html>