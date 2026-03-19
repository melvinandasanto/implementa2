<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Alumno</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h1>Eliminar Alumno</h1>

<form action="/alumno/{{ $alumnoE->id }}" method="POST">
    @csrf
    @method('DELETE')

    <fieldset disabled>
        <legend>Datos del alumno</legend>

        <div class="mb-3">
            <label for="id" class="form-label">ID</label>
            <input type="text" name="id" id="id" class="form-control" value="{{ $alumnoE->id }}">
        </div>

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" name="nombre" id="nombre" class="form-control" value="{{ $alumnoE->nombre }}">
        </div>

        <div class="mb-3">
            <label for="apellido" class="form-label">Apellido</label>
            <input type="text" name="apellido" id="apellido" class="form-control" value="{{ $alumnoE->apellido }}">
        </div>

        <div class="mb-3">
            <label for="edad" class="form-label">Edad</label>
            <input type="number" name="edad" id="edad" class="form-control" value="{{ $alumnoE->edad }}">
        </div>

    </fieldset>

    <button type="submit" class="btn btn-danger mt-3">
        Eliminar Alumno
    </button>

</form>

</body>
</html>