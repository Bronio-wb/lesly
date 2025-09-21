<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DesafioUsuario extends Model
{
    protected $table = 'desafios_usuarios'; // o 'desafiosusuarios' según tu base de datos
    protected $primaryKey = 'user_challenge_id'; // cámbialo si tu clave primaria es otra
    public $timestamps = false;
    protected $fillable = [
        'user_id',
        'challenge_id',
        'estado',
        'completado_en',
        'puntaje'
    ];

    public function usuario()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'user_id', 'user_id');
    }

    public function desafio()
    {
        return $this->belongsTo(\App\Models\Desafio::class, 'challenge_id', 'challenge_id');
    }
}