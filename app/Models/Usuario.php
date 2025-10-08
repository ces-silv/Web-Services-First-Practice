<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'usuario_id';

    protected $fillable = [
        'nombre',
        'apellido',
        'email',
        'password',
        'tipo',
        'created_at',
        'updated_at'
    ];

    public function prestamos()
    {
        return $this->hasMany(Prestamo::class, 'usuario_id', 'usuario_id');
    }
}
