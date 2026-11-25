<?php

namespace App\Contracts;

// Operaciones de autenticacion que el controlador necesita (SOLID: ISP + DIP)
interface AuthServiceInterface
{
    // Valida credenciales y genera token; retorna ['token' => ..., 'usuario' => [...]]
    public function login(array $datos): array;

    // Invalida la sesion del usuario (token NULL, sesion_activa false)
    public function logout(int $usuarioId): void;

    // Confirma que la sesion sigue vigente; retorna el usuario sin contrasena
    public function validar(int $usuarioId): array;
}
