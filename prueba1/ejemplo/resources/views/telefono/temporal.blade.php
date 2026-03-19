<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Lista de telefonos de {{ $infoCliente->id }}  {{ $infoCliente->nombreCliente }}</h1>
<a href="/telefono/crear/{{ $infoCliente->id }}">Crear telefono</a>

<table>
<thead>
    <tr>
        <th>Id</th>
        <th>Codigo telefono</th>
        <th>Numero Teléfono</th>
        <th>Editar</th>
        <th>Eliminar</th>
    </tr>
</thead>

<tbody>
    @foreach ($telefonos as $telefono)
    @if ($telefono->codigocliente == $infoCliente->id)
    <tr>
        <td>{{ $telefono->id }}</td>
        <td>{{ $telefono->codigocliente }}</td>
        <td>{{ $telefono->numero }}</td>
        <td><a href="/telefono/{{ $telefono->id }}/edit">Editar</a></td>
        <td><a href="/telefono/{{ $telefono->id }}">Eliminar</a></td>
    </tr>
    @endif
    
    @endforeach

</table>

</body>
</html>