<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categorías</title>
</head>
<body>
<main>

    <h1>Listado de Categorías</h1>

    <a href="{{ route('categorias.create') }}">Nueva Categoría</a>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    @if ($categorias->isEmpty())
        <p>No hay categorías registradas.</p>
    @else
        <table border="1" cellpadding="6">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categorias as $categoria)
                    <tr>
                        <td>
                            <a href="{{ route('categorias.show', $categoria) }}">
                                {{ $categoria->nombre }}
                            </a>
                        </td>
                        <td>
                            <a href="{{ route('categorias.edit', $categoria) }}">
                                Editar
                            </a>

                            <form action="{{ route('categorias.destroy', $categoria) }}"
                                  method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    onclick="return confirm('¿Eliminar esta categoría?')">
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