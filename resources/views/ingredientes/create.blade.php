<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Ingrediente</title>
</head>
<body>
<main>

    <h1>Nuevo Ingrediente</h1>

    <form action="{{ route('ingredientes.store') }}" method="POST">
        @csrf

        <p>
            <label for="nombre">Nombre</label><br>
            <input type="text" id="nombre" name="nombre"
                   value="{{ old('nombre') }}" maxlength="100" required>
        </p>

        @error('nombre')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <button type="submit">Guardar</button>
        <a href="{{ route('ingredientes.index') }}">Cancelar</a>
    </form>

</main>
</body>
</html>