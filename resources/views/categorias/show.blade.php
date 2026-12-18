<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de Categoría</title>
</head>
<body>
<main>

    <h1>Categoría: {{ $categoria->nombre }}</h1>

    <a href="{{ route('categorias.edit', $categoria) }}">Editar categoría</a>
    <a href="{{ route('categorias.index') }}">Volver al listado</a>

    <hr>

    <h2>Recetas públicas en esta categoría ({{ $categoria->recetas->count() }})</h2>

    @if($categoria->recetas->isEmpty())
        <p>No hay recetas públicas en esta categoría.</p>
    @else
        <table border="1" cellpadding="6">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Duración</th>
                    <th>Dificultad</th>
                    <th>Raciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categoria->recetas as $receta)
                    <tr>
                        <td>{{ $receta->titulo }}</td>
                        <td>{{ $receta->duracion }} min</td>
                        <td>{{ $receta->dificultad }}</td>
                        <td>{{ $receta->raciones }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</main>
</body>
</html>