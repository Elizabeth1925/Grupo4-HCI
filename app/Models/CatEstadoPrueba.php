<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatEstadoPrueba extends Model
{
    use HasFactory;

    protected $table = 'cat_estados_prueba';

    public $timestamps = false;

    protected $fillable = ['nombre'];

    public function pruebasUsabilidad()
    {
        return $this->hasMany(PruebaUsabilidad::class, 'estado_id');
    }
}
