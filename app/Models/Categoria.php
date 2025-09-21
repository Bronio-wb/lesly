<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categorias';
    protected $primaryKey = 'category_id';
    public $timestamps = false;
    protected $fillable = ['nombre', 'descripcion'];
}