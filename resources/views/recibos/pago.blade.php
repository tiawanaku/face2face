<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recibo de Pago</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        .empresa {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .title {
            text-align: center;
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .codigo {
            text-align: center;
            font-size: 11px;
            margin-bottom: 20px;
        }
        .section {
            margin-top: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }
    </style>
</head>
<body>

<div class="empresa">MICROCRÉDITOS FACE2FACE</div>
<div class="title">RECIBO DE PAGO</div>

<div class="codigo">
    Código de recibo: <strong>{{ $codigo }}</strong>
</div>

<div class="section">
    <strong>Cliente:</strong> {{ $cliente }} <br>
    <strong>CI:</strong> {{ $ci }} <br>
    <strong>Préstamo Nº:</strong> {{ $prestamo }}
</div>

<div class="section">
    <table>
        <thead>
            <tr>
                <th>Cuota</th>
                <th>Fecha de Pago</th>
                <th>Monto</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Cuota {{ $cuota }}</td>
                <td>{{ $fechaPago }}</td>
                <td>{{ $monto }} Bs</td>
            </tr>
        </tbody>
    </table>
</div>

<div class="section">
    <strong>Fecha de emisión:</strong> {{ $emitido }}
</div>

</body>
</html>
