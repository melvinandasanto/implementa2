<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Telefono</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h1>Eliminar Telefono</h1>

<form action="/telefono/{{ $telefono->id }}" method="POST">
    @csrf
    @method('DELETE')

    <fieldset disabled>
        <legend>Datos del telefono</legend>

        <div class="mb-3">
            <label for="id" class="form-label">ID</label>
            <input type="text" name="id" id="id" class="form-control" value="{{ $telefono->id }}">
        </div>

        <div class="mb-3">
            <label for="numero" class="form-label">Numero</label>
            <input type="text" name="numero" id="numero" class="form-control" value="{{ $telefono->numero }}">
        </div>

        <div class="mb-3">
            <label for="ciudad" class="form-label">Ciudad</label>
            <input type="text" name="ciudad" id="ciudad" class="form-control" value="{{ $cliente->ciudadCliente }}">
        </div>

    </fieldset>

    <button type="submit" class="btn btn-danger mt-3">
        Eliminar Telefono
    </button>

</form>

</body>
</html>