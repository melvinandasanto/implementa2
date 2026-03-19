<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Editar Telefono</h1>
    <form action="/telefono/{{ $telefono->id }}" method="POST">
    @csrf
    @method('PUT')

    <label for="">Numero</label>
    <input type="text" name="numero" id="numero" value="{{ $telefono->numero }}">
    <input type="text" name="apellidoCliente" id="apellidoCliente" value="{{ $cliente->apellidoCliente }}">
    
    <label for="">Ciudad</label>
    <input type="text" name="ciudadCliente" id="ciudadCliente" value="{{ $cliente->ciudadCliente }}">
    
    <button type="submit">Actualizar Cliente</button>
</body>
</html>