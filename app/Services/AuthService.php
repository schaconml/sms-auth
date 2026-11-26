<?php

namespace App\Services;

use App\Contracts\AuthServiceInterface;
use App\Exceptions\NoAutorizadoException;
use App\Exceptions\ProhibidoException;
use App\Exceptions\SolicitudInvalidaException;
use App\Models\Usuario;

// Reglas de negocio de autenticacion: login, logout y validacion de sesion
class AuthService implements AuthServiceInterface
{
    // Busca por usuario o correo, verifica clave (hash o texto plano semilla) y genera token
    public function login(array $datos): array
    {
        $identificador = trim((string) ($datos['identificador'] ?? $datos['usuario'] ?? $datos['correo'] ?? ''));
        $contrasena = (string) ($datos['contrasena'] ?? '');

        if ($identificador === '' || $contrasena === '') {
            throw new SolicitudInvalidaException('Identificador y contrasena son obligatorios');
        }

        $usuario = Usuario::where('usuario', $identificador)
            ->orWhere('correo', $identificador)
            ->first();

        if ($usuario === null || !$this->verificarClave($contrasena, (string) $usuario->contrasena)) {
            throw new NoAutorizadoException('Credenciales incorrectas');
        }

        if ($usuario->estado !== 'activo') {
            throw new ProhibidoException('Usuario inactivo');
        }

        $token = bin2hex(random_bytes(32));
        $usuario->token = $token;
        $usuario->sesion_activa = true;
        $usuario->save();

        return [
            'token' => $token,
            'usuario' => $this->publico($usuario),
        ];
    }

    // Invalida token y marca sesion_activa en false
    public function logout(int $usuarioId): void
    {
        $usuario = Usuario::find($usuarioId);

        if ($usuario === null) {
            throw new NoAutorizadoException();
        }

        $usuario->token = null;
        $usuario->sesion_activa = false;
        $usuario->save();
    }

    // Retorna el usuario si la sesion sigue activa; si no, 401
    public function validar(int $usuarioId): array
    {
        $usuario = Usuario::find($usuarioId);

        if ($usuario === null || !$usuario->sesion_activa || $usuario->estado !== 'activo') {
            throw new NoAutorizadoException();
        }

        return $this->publico($usuario);
    }

    // Soporta hash PHP y texto plano de las semillas (admin123, empleado123)
    private function verificarClave(string $plana, string $guardada): bool
    {
        $info = password_get_info($guardada);

        if (($info['algo'] ?? null) !== null) {
            return password_verify($plana, $guardada);
        }

        return hash_equals($guardada, $plana);
    }

    // Usuario sin contrasena para las respuestas JSON
    private function publico(Usuario $usuario): array
    {
        return [
            'id' => (int) $usuario->id,
            'nombre' => $usuario->nombre,
            'correo' => $usuario->correo,
            'usuario' => $usuario->usuario,
            'rol' => $usuario->rol,
            'sesion_activa' => (bool) $usuario->sesion_activa,
        ];
    }
}
