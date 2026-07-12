<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Libro</title>
</head>
<body>
    <h1>Editar Libro: {{ $libro->titulo }}</h1>

    <form action="{{ route('libros.update', $libro->id) }}" method="POST">
        @csrf
        @method('PUT') <p>
            <label>Título *:</label><br>
            <input type="text" name="titulo" value="{{ $libro->titulo }}" required>
        </p>

        <p>
            <label>Autor *:</label><br>
            <input type="text" name="autor" value="{{ $libro->autor }}" required>
        </p>

        <p>
            <label>Año de Publicación:</label><br>
            <input type="number" name="anio_publicacion" value="{{ $libro->anio_publicacion }}">
        </p>

        <p>
            <label>ISBN:</label><br>
            <input type="text" name="isbn" value="{{ $libro->isbn }}">
        </p>

        <p>
            <label>Editorial:</label><br>
            <input type="text" name="editorial" value="{{ $libro->editorial }}">
        </p>

        <p>
            <label>Categoría:</label><br>
            <input type="text" name="categoria" value="{{ $libro->categoria }}">
        </p>

        <p>
            <label>Descripción:</label><br>
            <textarea name="descripcion" rows="4" cols="40">{{ $libro->descripcion }}</textarea>
        </p>

        <button type="submit" style="background: blue; color: white; padding: 10px;">Actualizar Libro</button>
        <a href="{{ route('libros.index') }}">Cancelar</a>
    </form>
</body>
</html>