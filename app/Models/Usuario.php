<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;


class Usuario extends Authenticatable
{
    protected $table = 'usuarios';
    protected $primaryKey = 'user_id';
    public $timestamps = false;

    protected $fillable = [
        'username',
        'nombre',
        'apellido',
        'email',
        'password_hash',
        'rol',
        'estado',
        'creado_en',
        'ultimo_login',
    ];

    // Laravel espera "password", así que le decimos que use password_hash
    public function getAuthPassword()
    {
        return $this->password_hash;
    }
}