<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Empleados</h1>
<a href="empleado/create">Crear Empleado</a>

<table>
<thead>
    <tr>
        <th>Id</th>
        <th>Codigo Empleado</th>
        <th>Nombre Empleado</th>
        <th>Apellido Empleado</th>
        <th>Telefono Empleado</th>
        <th>Direccion Empleado</th>
        <th>Cargo Empleado</th>
        <th>Editar</th>
        <th>Eliminar</th>
        <th>Agregar Teléfono</th>
    </tr>
</thead>

<tbody>
    @foreach ($empleados as $empleado)
    <tr>
        <td>{{ $empleado->id }}</td>
        <td>{{ $empleado->codigo_empleado }}</td>
        <td>{{ $empleado->nombre }}</td>
        <td>{{ $empleado->apellido }}</td>
        <td>{{ $empleado->telefono }}</td>
        <td>{{ $empleado->direccion }}</td>
        <td>{{ $empleado->cargo }}</td>
        <td><a href="/empleado/{{ $empleado->id }}/edit">Editar</a></td>
        <td><a href="/empleado/{{ $empleado->id }}">Eliminar</a></td>
    </tr>
    @endforeach

</table>

</body>
</html>