<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Editar Empleado</h1>
    <form action="{{ route('empleado.update', $empleado->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label for="codigo_empleado">Código Empleado</label>
    <input type="text" name="codigo_empleado" value="{{ $empleado->codigo_empleado }}" required>

    <label for="nombre">Nombre</label>
    <input type="text" name="nombre" value="{{ $empleado->nombre }}" required>

    <label for="apellido">Apellido</label>
    <input type="text" name="apellido" value="{{ $empleado->apellido }}" required>

    <label for="telefono">Teléfono</label>
    <input type="text" name="telefono" value="{{ $empleado->telefono }}">

    <label for="direccion">Dirección</label>
    <input type="text" name="direccion" value="{{ $empleado->direccion }}">

    <label for="cargo">Cargo</label>
    <input type="text" name="cargo" value="{{ $empleado->cargo }}" required>

    <button type="submit">Actualizar</button>
</form>

</body>
</html>