<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Logro extends Model
{
    protected $table = 'logros';
    protected $primaryKey = 'achievement_id';
    public $timestamps = false;
    protected $fillable = [
        'titulo',
        'descripcion',
        'criterios',
        'language_id'
    ];

    public function lenguaje()
    {
        return $this->belongsTo(\App\Models\Lenguaje::class, 'language_id', 'language_id');
    }
}