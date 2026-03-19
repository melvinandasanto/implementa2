<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Cliente</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h1>Agregar cliente</h1>

<form action="{{ route('cliente.store') }}" method="POST">
    @csrf

    <fieldset>
        <legend>Datos del cliente</legend>

        <div class="mb-3">
            <label for="codigo" class="form-label">Codigo Cliente</label>
            <input type="text" name="codigoCliente" id="codigo" class="form-control">
        </div>

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre Cliente</label>
            <input type="text" name="nombreCliente" id="nombre" class="form-control">
        </div>

        <div class="mb-3">
            <label for="apellido" class="form-label">Apellido Cliente</label>
            <input type="text" name="apellidoCliente" id="apellido" class="form-control">
        </div>

        <div class="mb-3">
            <label for="ciudad" class="form-label">Ciudad Cliente</label>
            <input type="text" name="ciudadCliente" id="ciudad" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">
            Guardar cliente
        </button>

    </fieldset>

</form>

</body>
</html>