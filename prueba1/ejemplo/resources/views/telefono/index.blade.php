<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
     <div class="container">
    <h1>Lista de telefonos de {{ $infoCliente->id }}  {{ $infoCliente->nombreCliente }}</h1>

    <a href="/telefono/crear/{{ $infoCliente->id }}" class="btn btn-primary">Crear telefono</a>
<table class="table">
    <thead>
        <tr>
            <th scope="col">Id</th>
            <th scope="col">Codigo telefono</th>
            <th scope="col">Numero Teléfono</th>
            <th scope="col">Editar</th>
            <th scope="col">Eliminar</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($telefonos as $telefono)
        @if ($telefono->codigocliente == $infoCliente->id)
        <tr>
            <td>{{ $telefono->id }}</td>
            <td>{{ $telefono->codigocliente }}</td>
            <td>{{ $telefono->numero }}</td>
            <td><a href="/telefono/{{ $telefono->id }}/edit" class="btn btn-warning">Editar</a></td>
            <td><a href="/telefono/{{ $telefono->id }}" class="btn btn-danger">Eliminar</a></td>
        </tr>
    @endif
        @endforeach

</table>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>