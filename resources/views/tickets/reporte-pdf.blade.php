<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte General de Tickets - UPT Mariscal Sucre</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #003366; padding-bottom: 10px; }
        .header h2 { margin: 0; color: #003366; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #003366; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .badge { padding: 4px 8px; border-radius: 4px; font-weight: bold; font-size: 10px; }
        .Abierto { background-color: #d4edda; color: #155724; }
        .Pendiente { background-color: #fff3cd; color: #856404; }
        .Cerrado { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body onload="window.print()"> <!-- Activa automáticamente el diálogo de guardar PDF -->
    <div class="header">
        <h2>Universidad Politécnica Territorial "Mariscal Sucre"</h2>
        <h3>Reporte General de Tickets de Soporte - Help Desk</h3>
        <p>Fecha de emisión: {{ date('d-m-Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuario / Solicitante</th>
                <th>Departamento</th>
                <th>Categoría</th>
                <th>Título del Problema</th>
                <th>Estado</th>
                <th>Asignado A</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tickets as $ticket)
            <tr>
                <td>#{{ $ticket->id }}</td>
                <td>{{ $ticket->nombres }} {{ $ticket->apellidos }}<br><small>{{ $ticket->correo }}</small></td>
                <td>{{ $ticket->departamento }}</td>
                <td>{{ $ticket->categoria }}</td>
                <td>{{ $ticket->titulo }}</td>
                <td><span class="badge {{ $ticket->estado }}">{{ $ticket->estado }}</span></td>
                <td>{{ $ticket->tecnico }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>