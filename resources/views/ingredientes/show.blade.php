<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $ingrediente->nombre }}</title>
</head>
<body>
<main>

    <h1>{{ $ingrediente->nombre }}</h1>

    <h2>Recetas que lo utilizan</h2>

    @if ($ingrediente->recetas->isEmpty())
        <p>Ningún ingrediente registrado lo utiliza todavía.</p>
    @else
        <ul>
            @foreach($ingrediente->recetas as $receta)
                <li>
                    {{ $receta->titulo }}
                    ({{ $receta->pivot->cantidad }} {{ $receta->pivot->unidad }})
                </li>
            @endforeach
        </ul>
    @endif

    <p>
        <a href="{{ route('ingredientes.edit', $ingrediente) }}">Editar</a>
        <a href="{{ route('ingredientes.index') }}">Volver al listado</a>
    </p>

</main>
</body>
</html>