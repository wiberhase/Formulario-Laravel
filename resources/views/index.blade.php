<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Libros</title>
</head>
<body>
    <h1>Gestión de Libros</h1>

    <a href="{{ route('libros.create') }}" style="background: green; color: white; padding: 8px 12px; text-decoration: none; inline-block;">
        + Agregar Nuevo Libro
    </a>
    <br><br>

    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 10px; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead style="background: #f2f2f2;">
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Autor</th>
                <th>Año</th>
                <th>ISBN</th>
                <th>Editorial</th>
                <th>Categoría</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($libros as $libro)
                <tr>
                    <td>{{ $libro->id }}</td>
                    <td><strong>{{ $libro->titulo }}</strong></td>
                    <td>{{ $libro->autor }}</td>
                    <td>{{ $libro->anio_publicacion ?? 'N/A' }}</td>
                    <td>{{ $libro->isbn ?? 'N/A' }}</td>
                    <td>{{ $libro->editorial ?? 'N/A' }}</td>
                    <td>{{ $libro->categoria ?? 'N/A' }}</td>
                    <td>{{ $libro->descripcion ?? 'Sin descripción' }}</td>
                    <td>
                        <a href="{{ route('libros.edit', $libro->id) }}">Editar</a> | 
                        <a href="{{ route('libros.show', $libro->id) }}" style="color: red;">Eliminar</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>