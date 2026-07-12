<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    use HasFactory;

    // Le decimos a Laravel qué campos se pueden llenar desde un formulario
    protected $fillable = ['titulo', 'autor', 'anio_publicacion', 'isbn', 'editorial', 'categoria', 'descripcion'];
}