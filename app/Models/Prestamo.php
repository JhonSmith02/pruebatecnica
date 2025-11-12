<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestamo extends Model
{
    protected $fillable = [
        'usuario_id',
        'libro_id',
        'fecha_prestamo',
        'fecha_devolucion_estimada',
        'fecha_devolucion_real',
        'estado'
    ];

    public function usuario(){
        return $this->belongsTo(Usuario::class);
    }
    
    public function libro(){
        return $this->belongsTo(Libro::class);
    }
}
