<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatPrioridad extends Model
{
    use HasFactory;

    protected $table = 'cat_prioridades';

    public $timestamps = false;

    protected $fillable = ['nombre'];

    public function hallazgos()
    {
        return $this->hasMany(Hallazgo::class, 'prioridad_id');
    }
}
