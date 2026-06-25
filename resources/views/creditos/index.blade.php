<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CREDITOS PINCHICHA</title>
</head>
<body>
    <h1>Reporte Financiero - Inversiones Pichincha</h1>
    <h2>Ingresar Nuevo Cliente</h2>
<form action="/creditos/procesar" method="POST">
    @csrf
    <input type="text" name="cedula" placeholder="Cédula" required>
    <input type="text" name="nombre" placeholder="Nombre completo" required>
    
    <select name="tipo" required>
        <option value="">Seleccione Producto...</option>
        <option value="1">1 - Vivienda</option>
        <option value="2">2 - Estudios</option>
        <option value="3">3 - Vehículo</option>
        <option value="4">4 - Viaje</option>
    </select>

    <input type="number" name="valor" placeholder="Valor del crédito" required>
    <input type="number" name="plazo" placeholder="Plazo en meses" required>
    
    <button type="submit">Calcular y Guardar</button>
</form>
<hr>

<table border="1">
    <thead>
        <tr>
            <th>Cédula</th>
            <th>Nombre</th>
            <th>Tipo Producto</th>
            <th>Cant. Cuotas</th>
            <th>Valor Cuota</th>
            <th>Crédito Solicitado</th>
            <th>Total a Pagar (Con Interés)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($resultados as $r)
        <tr>
            <td>{{ $r['cedula'] }}</td>
            <td>{{ $r['nombre'] }}</td>
            <td>{{ $r['tipo'] }}</td>
            <td>{{ $r['plazo'] }}</td>
            <td>${{ number_format($r['cuota'], 2) }}</td>
            <td>${{ number_format($r['valor_credito'], 2) }}</td>
            <td>${{ number_format($r['total_pagar'], 2) }}</td>
        </tr>
        @endforeach
    </tbody>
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