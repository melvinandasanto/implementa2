<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Eliminar Empleado</h1>
    <form action="/empleado/{{ $empleado->id }}" method="POST">
    @csrf
    @method('DELETE')
    <label for="id">ID</label>
    <input type="text" name="id" id="id" value="{{ $empleado->id }}">
    <label for="cod">Codigo Empleado</label>
    <input type="text" name="codigo" id="codigo", value="{{ $empleado->codigo_empleado }}">
    <label for="nom">Nombre</label>
    <input type="text" name="nombre" id="nombre", value="{{ $empleado->nombre }}">
    <label for="">Apellido</label>
    <input type="text" name="apellido" id="apellido" value="{{ $empleado->apellido }}">
    <label for="tel">Teléfono</label>
    <input type="text" name="telefono" id="telefono" value="{{ $empleado->telefono }}">
    <label for="dir">Dirección</label>
    <input type="text" name="direccion" id="direccion" value="{{ $empleado->direccion }}">
    <label for="car">Cargo</label>
    <input type="text" name="cargo" id="cargo" value="{{ $empleado->cargo }}">
    <button type="submit">Eliminar Empleado</button>
</body>
</html>