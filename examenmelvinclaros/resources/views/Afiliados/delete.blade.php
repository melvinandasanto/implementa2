<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Eliminar Afiliado</h1>
    <form action="/afiliado/{{ $afiliado->id }}" method="POST">
    @csrf
    @method('DELETE')
    <label for="id">ID</label>
    <input type="text" name="id" id="id" value="{{ $afiliado->id }}">
    <label for="cod">Codigo Afiliado</label>
    <input type="text" name="codigo" id="codigo", value="{{ $afiliado->codigo_afiliado }}">
    <label for="nom">Nombre</label>
    <input type="text" name="nombre" id="nombre", value="{{ $afiliado->nombre }}">
    <label for="">Apellido</label>
    <input type="text" name="apellido" id="apellido" value="{{ $afiliado->apellido }}">
    <label for="tel">Teléfono</label>
    <input type="text" name="telefono" id="telefono" value="{{ $afiliado->telefono }}">
    <label for="dir">Dirección</label>
    <input type="text" name="direccion" id="direccion" value="{{ $afiliado->direccion }}">
    <label for="car">Saldo</label>
    <input type="text" name="saldo" id="saldo" value="{{ $afiliado->saldo }}">
    <button type="submit">Eliminar Afiliado</button>
</body>
</html>