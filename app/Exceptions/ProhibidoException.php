<?php

namespace App\Exceptions;

// Usuario inactivo o sin permiso (403)
class ProhibidoException extends ReglaNegocioException
{
    public function __construct(string $mensaje = 'Acceso prohibido')
    {
        parent::__construct($mensaje, 403);
    }
}
