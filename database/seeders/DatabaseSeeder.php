<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Libro; // <-- ¡Importante agregar tu modelo aquí!

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Puedes borrar o comentar lo que estaba de "User"
        
        // Creamos el primer libro de prueba
        Libro::create([
            'titulo' => 'Cien años de soledad',
            'autor' => 'Gabriel García Márquez',
            'anio_publicacion' => 1967,
            'isbn' => '978-0307474728',
            'editorial' => 'Sudamericana',
            'categoria' => 'Novela',
            'descripcion' => 'Obra maestra de la literatura hispanoamericana y universal.'
        ]);

        // Creamos un segundo libro
        Libro::create([
            'titulo' => 'El principito',
            'autor' => 'Antoine de Saint-Exupéry',
            'anio_publicacion' => 1943,
            'isbn' => '978-0156012195',
            'editorial' => 'Reynal & Hitchcock',
            'categoria' => 'Fábula',
            'descripcion' => 'Un cuento poético que viene acompañado de ilustraciones.'
        ]);

        Libro::create([
            'titulo' => 'El libro de las siete reinas',
            'autor' => 'George R. R. Martin',
            'anio_publicacion' => 1997,
            'isbn' => '978-0345391839',
            'editorial' => 'Penguin Random House',
            'categoria' => 'Novela',
            'descripcion' => 'Una novela de terror que habla de la guerra de las siete reinas.'
        ]);

        
        // Puedes copiar y pegar el bloque de arriba para agregar todos los que quieras
    }
}