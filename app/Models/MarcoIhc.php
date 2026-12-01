<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarcoIhc extends Model
{
    use HasFactory;

    protected $table = 'marcos_ihc';

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'icono',
        'color',
        'orden',
    ];

    public function criterios()
    {
        return $this->hasMany(CriterioIhc::class, 'marco_ihc_id')->orderBy('orden');
    }
}
