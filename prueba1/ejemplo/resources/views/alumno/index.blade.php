<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Alumnos</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h1>Lista de alumnos</h1>

<a href="alumno/create" class="btn btn-success mb-3">Crear alumno</a>

<table class="table table-bordered table-striped">
<thead class="table-dark">
    <tr>
        <th>Id</th>
        <th>Nombre</th>
        <th>Apellido</th>
        <th>Edad</th>
        <th>Editar</th>
        <th>Eliminar</th>
    </tr>
</thead>

<tbody>
    @foreach ($alumnos as $alumno)
    <tr>
        <td>{{ $alumno->id }}</td>
        <td>{{ $alumno->nombre }}</td>
        <td>{{ $alumno->apellido }}</td>
        <td>{{ $alumno->edad }}</td>

        <td>
            <a href="/alumno/{{ $alumno->id }}/edit" class="btn btn-warning btn-sm">
                Editar
            </a>
        </td>

        <td>
            <form action="{{ route('alumno.destroy', $alumno->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">
                    Eliminar
                </button>
            </form>
        </td>

    </tr>
    @endforeach
</tbody>

</table>

</body>
</html>