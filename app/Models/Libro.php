<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'autor',
        'isbn',
        'editorial',
        'fecha_publicacion',
        'descripcion',
        'portada_url',
        'stock',
        'es_gratuito',
        'link_descarga',
        'link_compra',
    ];
}
