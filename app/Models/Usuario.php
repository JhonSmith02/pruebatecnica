<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $fillable = ['nombre', 'email', 'telefono', 'estado'];

    public function prestamos(){
        return $this->hasMany(Prestamo::class);
    }
}
