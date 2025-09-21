<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Desafio extends Model
{
    protected $table = 'desafios';
    protected $primaryKey = 'challenge_id';
    public $timestamps = false;
    protected $fillable = [
        'course_id',
        'language_id',
        'titulo',
        'descripcion',
        'dificultad',
        'solucion'
    ];
    public function curso()
    {
    return $this->belongsTo(\App\Models\Curso::class, 'course_id', 'course_id');
    }
    public function lenguaje()
    {
    return $this->belongsTo(\App\Models\Lenguaje::class, 'language_id', 'language_id');
    }
}