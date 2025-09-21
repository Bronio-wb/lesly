<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    protected $table = 'cursos';
    protected $primaryKey = 'course_id';
    public $timestamps = false;
    protected $fillable = [
        'titulo',
        'descripcion',
        'nivel',
        'language_id',
        'category_id',
        'creado_por',
        'estado'
    ];
}