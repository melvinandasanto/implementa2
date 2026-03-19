<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Empleado</title>
</head>
<body class="container mt-5">

    <h1>Agregar empleado</h1>

    <form action="{{ route('afiliado.store') }}" method="POST">
        @csrf

        <fieldset>
            <legend>Datos del empleado</legend>

            <div>
                <label for="codigo_afiliado">Código Afiliado</label>
                <input type="text" name="codigo_afiliado" id="codigo_afiliado">
            </div>

            <div>
                <label for="nombre">Nombre Afiliado</label>
                <input type="text" name="nombre" id="nombre">
            </div>

            <div>
                <label for="apellido">Apellido Afiliado</label>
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
                <label for="saldo">Saldo</label>
                <input type="text" name="saldo" id="saldo">
            </div>

            <button type="submit">Guardar empleado</button>
        </fieldset>
    </form>

</body>
</html>
