<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Clientes</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h1>Lista de clientes</h1>

<a href="cliente/create" class="btn btn-success mb-3">
    Crear Cliente
</a>

<table class="table table-bordered table-striped">
<thead class="table-dark">
    <tr>
        <th>Id</th>
        <th>Codigo Cliente</th>
        <th>Nombre Cliente</th>
        <th>Apellido Cliente</th>
        <th>Ciudad Cliente</th>
        <th>Editar</th>
        <th>Eliminar</th>
        <th>Agregar Teléfono</th>
    </tr>
</thead>

<tbody>
    @foreach ($clientes as $cliente)
    <tr>
        <td>{{ $cliente->id }}</td>
        <td>{{ $cliente->codigoCliente }}</td>
        <td>{{ $cliente->nombreCliente }}</td>
        <td>{{ $cliente->apellidoCliente }}</td>
        <td>{{ $cliente->ciudadCliente }}</td>

        <td>
            <a href="/cliente/{{ $cliente->id }}/edit" class="btn btn-warning btn-sm">
                Editar
            </a>
        </td>

        <td>
            <a href="/cliente/{{ $cliente->id }}" class="btn btn-danger btn-sm">
                Eliminar
            </a>
        </td>

        <td>
            <a href="/telefono/{{ $cliente->id }}" class="btn btn-primary btn-sm">
                Agregar Teléfono
            </a>
        </td>

    </tr>
    @endforeach
</tbody>

</table>

</body>
</html>