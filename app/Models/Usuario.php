<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;

// Modelo de la tabla usuarios (sms-auth)
class Usuario extends Model
{
    protected $table = 'usuarios';

    protected $fillable = [
        'nombre', 'correo', 'usuario', 'contrasena',
        'rol', 'token', 'sesion_activa', 'estado',
    ];

    protected $hidden = ['contrasena'];

    protected $casts = [
        'sesion_activa' => 'boolean',
    ];

    // Las fechas salen como "2026-12-04 10:00:00" y no en formato ISO
    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }
}
