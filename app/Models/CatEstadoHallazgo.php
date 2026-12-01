<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatEstadoHallazgo extends Model
{
    use HasFactory;

    protected $table = 'cat_estados_hallazgo';

    public $timestamps = false;

    protected $fillable = ['nombre'];

    public function hallazgos()
    {
        return $this->hasMany(Hallazgo::class, 'estado_id');
    }
}
