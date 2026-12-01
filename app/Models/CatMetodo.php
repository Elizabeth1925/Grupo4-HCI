<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatMetodo extends Model
{
    use HasFactory;

    protected $table = 'cat_metodos';

    public $timestamps = false;

    protected $fillable = ['nombre'];

    public function pruebasUsabilidad()
    {
        return $this->hasMany(PruebaUsabilidad::class, 'metodo_id');
    }
}
