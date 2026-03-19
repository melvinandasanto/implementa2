<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Editar Empleado</h1>
    <form action="{{ route('afiliado.update', $afiliado->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label for="codigo_afiliado">Código Afiliado</label>
    <input type="text" name="codigo_afiliado" value="{{ $afiliado->codigo_afiliado }}" required>

    <label for="nombre">Nombre</label>
    <input type="text" name="nombre" value="{{ $afiliado->nombre }}" required>

    <label for="apellido">Apellido</label>
    <input type="text" name="apellido" value="{{ $afiliado->apellido }}" required>

    <label for="telefono">Teléfono</label>
    <input type="text" name="telefono" value="{{ $afiliado->telefono }}">

    <label for="direccion">Dirección</label>
    <input type="text" name="direccion" value="{{ $afiliado->direccion }}">

    <label for="saldo">Saldo</label>
    <input type="text" name="saldo" value="{{ $afiliado->saldo }}" required>

    <button type="submit">Actualizar</button>
</form>

</body>
</html>