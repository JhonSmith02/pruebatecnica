<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Autor extends Model
{
    protected $fillable = ['nombre', 'apellido', 'fecha_nacimiento', 'nacionalidad'];

    //Esto sera una ralacion de muchos a muchos
    public function libros(){
        return $this->belongsTo(Libro::class, 'autor_libro')->withPivot('orden_autor');
    }
}
