<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    protected $fillable = ['titulo', 'isbn', 'anio_publicado', 'numero_gainas', 'stock_disponible']; 

    public function autores(){
        return $this->belongsToMany(Autor::class, 'autor_libro')->withPivot('orden_autor');
    }

    public function prestamos(){
        return $this->hasMany(Prestamo::class);
    }
}
