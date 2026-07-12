<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Libro</title>
</head>
<body>
    <h1>Agregar Nuevo Libro</h1>

    <form action="{{ route('libros.store') }}" method="POST">
        @csrf

        <p>
            <label>Título *:</label><br>
            <input type="text" name="titulo" required width="100%">
        </p>

        <p>
            <label>Autor *:</label><br>
            <input type="text" name="autor" required>
        </p>

        <p>
            <label>Año de Publicación:</label><br>
            <input type="number" name="anio_publicacion">
        </p>

        <p>
            <label>ISBN:</label><br>
            <input type="text" name="isbn">
        </p>

        <p>
            <label>Editorial:</label><br>
            <input type="text" name="editorial">
        </p>

        <p>
            <label>Categoría:</label><br>
            <input type="text" name="categoria">
        </p>

        <p>
            <label>Descripción:</label><br>
            <textarea name="descripcion" rows="4" cols="40"></textarea>
        </p>

        <button type="submit" style="background: green; color: white; padding: 10px;">Guardar Libro</button>
        <a href="{{ route('libros.index') }}">Cancelar</a>
    </form>
</body>
</html>