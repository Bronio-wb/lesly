<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lenguaje extends Model
{
    protected $table = 'lenguajes';
    protected $primaryKey = 'language_id';
    public $timestamps = false;
    protected $fillable = ['nombre', 'descripcion'];
}