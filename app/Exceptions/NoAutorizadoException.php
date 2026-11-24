<?php

namespace App\Exceptions;

// Credenciales o sesion no valida (401)
class NoAutorizadoException extends ReglaNegocioException
{
    public function __construct(string $mensaje = 'No autorizado o sesion expirada')
    {
        parent::__construct($mensaje, 401);
    }
}
