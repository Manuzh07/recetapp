<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ingredientes</title>
</head>
<body>
<main>

    <h1>Listado de Ingredientes</h1>

    <a href="{{ route('ingredientes.create') }}">Nuevo Ingrediente</a>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    @if ($ingredientes->isEmpty())
        <p>No hay ingredientes registrados.</p>
    @else
        <table border="1" cellpadding="6">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ingredientes as $ingrediente)
                    <tr>
                        <td>
                            <a href="{{ route('ingredientes.show', $ingrediente) }}">
                                {{ $ingrediente->nombre }}
                            </a>
                        </td>
                        <td>
                            <a href="{{ route('ingredientes.edit', $ingrediente) }}">
                                Editar
                            </a>

                            <form action="{{ route('ingredientes.destroy', $ingrediente) }}"
                                  method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    onclick="return confirm('¿Eliminar este ingrediente?')">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</main>
</body>
</html>