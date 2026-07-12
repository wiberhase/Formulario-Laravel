<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmar Eliminación</title>
</head>
<body>
    <div style="border: 2px solid red; padding: 20px; max-width: 500px; margin: 40px auto; text-align: center;">
        <h1 style="color: red;">¿Confirmas que deseas eliminar este libro?</h1>
        
        <p>Esta acción no se puede deshacer. Estás por borrar el siguiente registro:</p>
        
        <ul style="text-align: left; display: inline-block;">
            <li><strong>Título:</strong> {{ $libro->titulo }}</li>
            <li><strong>Autor:</strong> {{ $libro->autor }}</li>
            <li><strong>ISBN:</strong> {{ $libro->isbn ?? 'N/A' }}</li>
        </ul>

        <br><br>
        
        <form action="{{ route('libros.destroy', $libro->id) }}" method="POST">
            @csrf
            @method('DELETE')
            
            <button type="submit" style="background: red; color: white; padding: 10px 20px; cursor: pointer;">
                Sí, Eliminar Definitivamente
            </button>
            
            <a href="{{ route('libros.index') }}" style="margin-left: 15px; text-decoration: none; color: black;">
                No, Cancelar
            </a>
        </form>
    </div>
</body>
</html>