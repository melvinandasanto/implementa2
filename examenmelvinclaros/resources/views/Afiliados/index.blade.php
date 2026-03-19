<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Afiliados</h1>
<a href="afiliado/create">Crear Afiliado</a>

<table>
<thead>
    <tr>
        <th>Id</th>
        <th>Codigo Afiliado</th>
        <th>Nombre Afiliado</th>
        <th>Apellido Afiliado</th>
        <th>Telefono Afiliado</th>
        <th>Direccion Afiliado</th>
        <th>Saldo Afiliado</th>
        <th>Editar</th>
        <th>Eliminar</th>
        <th>Agregar Teléfono</th>
    </tr>
</thead>

<tbody>
    @foreach ($afiliados as $afiliado)
    <tr>
        <td>{{ $afiliado->id }}</td>
        <td>{{ $afiliado->codigo_afiliado }}</td>
        <td>{{ $afiliado->nombre }}</td>
        <td>{{ $afiliado->apellido }}</td>
        <td>{{ $afiliado->telefono }}</td>
        <td>{{ $afiliado->direccion }}</td>
        <td>{{ $afiliado->saldo }}</td>
        <td><a href="/afiliado/{{ $afiliado->id }}/edit">Editar</a></td>
        <td><a href="/afiliado/{{ $afiliado->id }}">Eliminar</a></td>
    </tr>
    @endforeach

</table>

</body>
</html>