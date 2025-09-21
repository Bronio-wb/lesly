<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgresoUsuario extends Model
{
    protected $table = 'progreso_usuarios';
    protected $primaryKey = 'progress_id';
    public $timestamps = false;
    protected $fillable = [
        'user_id',
        'lesson_id',
        'estado',
        'completado_en',
        'puntaje'
    ];
    public function leccion()
    {
    return $this->belongsTo(\App\Models\Leccion::class, 'lesson_id', 'lesson_id');
    }
}