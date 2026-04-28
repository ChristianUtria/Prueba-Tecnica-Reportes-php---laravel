<!DOCTYPE html>
<html>
<head>
    <title>Reporte de Ventas</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 8px; }
        th { background: #eee; }
    </style>
</head>
<body>

<h2>Reporte de Ventas por Producto</h2>

<table>
    <thead>
        <tr>
            <th>Producto</th>
            <th>Referencia</th>
            <th>Cantidad</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($reporte as $r)
        <tr>
            <td>{{ $r->name }}</td>
            <td>{{ $r->reference }}</td>
            <td>{{ $r->total_quantity }}</td>
            <td>${{ $r->total_sales }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>