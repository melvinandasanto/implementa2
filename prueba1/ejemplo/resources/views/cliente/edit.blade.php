<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cliente</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h1>Editar Cliente</h1>

<form action="/cliente/{{ $cliente->id }}" method="POST">
    @csrf
    @method('PUT')

    <fieldset>
        <legend>Datos del cliente</legend>

        <div class="mb-3">
            <label for="codigoCliente" class="form-label">Codigo</label>
            <input type="text" 
                   name="codigoCliente" 
                   id="codigoCliente" 
                   class="form-control"
                   value="{{ $cliente->codigoCliente }}" 
                   readonly>
        </div>

        <div class="mb-3">
            <label for="nombreCliente" class="form-label">Nombre</label>
            <input type="text" 
                   name="nombreCliente" 
                   id="nombreCliente" 
                   class="form-control"
                   value="{{ $cliente->nombreCliente }}">
        </div>

        <div class="mb-3">
            <label for="apellidoCliente" class="form-label">Apellido</label>
            <input type="text" 
                   name="apellidoCliente" 
                   id="apellidoCliente" 
                   class="form-control"
                   value="{{ $cliente->apellidoCliente }}">
        </div>

        <div class="mb-3">
            <label for="ciudadCliente" class="form-label">Ciudad</label>
            <input type="text" 
                   name="ciudadCliente" 
                   id="ciudadCliente" 
                   class="form-control"
                   value="{{ $cliente->ciudadCliente }}">
        </div>

        <button type="submit" class="btn btn-warning">
            Actualizar Cliente
        </button>

    </fieldset>

</form>

</body>
</html>