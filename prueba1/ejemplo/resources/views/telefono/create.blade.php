<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Telefono</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h1>Agregar telefono</h1>

<form action="{{ route('telefono.store') }}" method="POST">
    @csrf

    <fieldset>
        <legend>Datos del telefono</legend>

        <div class="mb-3">
            <label for="codigo" class="form-label">Codigo cliente</label>
            <input type="text" 
                   name="codigocliente" 
                   id="codigo"
                   class="form-control"
                   value="{{ $codigocliente }}">
        </div>

        <div class="mb-3">
            <label for="numero" class="form-label">Numero Telefono</label>
            <input type="text" 
                   name="numero" 
                   id="numero"
                   class="form-control"
                   placeholder="Ingrese numero">
        </div>

        <button type="submit" class="btn btn-primary">
            Guardar telefono
        </button>

    </fieldset>

</form>

</body>
</html>