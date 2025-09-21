<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leccion extends Model
{
    protected $table = 'lecciones';
    protected $primaryKey = 'lesson_id';
    public $timestamps = false;
    protected $fillable = [
        'course_id',
        'titulo',
        'contenido',
        'orden',
        'estado'
    ];
    // app/Models/Leccion.php

public function curso()
{
    return $this->belongsTo(\App\Models\Curso::class, 'course_id', 'course_id');
}
}