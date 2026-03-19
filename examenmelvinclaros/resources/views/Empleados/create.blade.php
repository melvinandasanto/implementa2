<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Empleado</title>
</head>
<body class="container mt-5">

    <h1>Agregar empleado</h1>

    <form action="{{ route('empleado.store') }}" method="POST">
        @csrf

        <fieldset>
            <legend>Datos del empleado</legend>

            <div>
                <label for="codigo_empleado">Código Empleado</label>
                <input type="text" name="codigo_empleado" id="codigo_empleado">
            </div>

            <div>
                <label for="nombre">Nombre Empleado</label>
                <input type="text" name="nombre" id="nombre">
            </div>

            <div>
                <label for="apellido">Apellido Empleado</label>
                <input type="text" name="apellido" id="apellido">
            </div>

            <div>
                <label for="telefono">Teléfono</label>
                <input type="text" name="telefono" id="telefono">
            </div>

            <div>
                <label for="direccion">Dirección</label>
                <input type="text" name="direccion" id="direccion">
            </div>

            <div>
                <label for="cargo">Cargo</label>
                <input type="text" name="cargo" id="cargo">
            </div>

            <button type="submit">Guardar empleado</button>
        </fieldset>
    </form>

</body>
</html>
