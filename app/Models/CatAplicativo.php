<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatAplicativo extends Model
{
    use HasFactory;

    protected $table = 'cat_aplicativos';

    public $timestamps = false;

    protected $fillable = ['nombre', 'url'];

    public function sesiones()
    {
        return $this->hasMany(Sesion::class, 'aplicativo_id');
    }

    public function backlogHistories()
    {
        return $this->hasMany(SprintBacklogHistory::class, 'aplicativo_id');
    }
}
