<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatSeveridad extends Model
{
    use HasFactory;

    protected $table = 'cat_severidades';

    public $timestamps = false;

    protected $fillable = ['nombre'];

    public function observaciones()
    {
        return $this->hasMany(Observacion::class, 'severidad_id');
    }

    public function hallazgos()
    {
        return $this->hasMany(Hallazgo::class, 'severidad_id');
    }
}
