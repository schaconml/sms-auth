<?php

namespace App\Controllers;

use App\Contracts\AuthServiceInterface;
use App\Exceptions\ReglaNegocioException;
use App\Support\JsonResponse;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

// Traduce HTTP a llamadas del servicio y de vuelta a JSON (sin reglas de negocio)
class AuthController
{
    public function __construct(
        private AuthServiceInterface $servicio,
        private JsonResponse $json
    ) {
    }

    // POST /auth/login (publico)
    public function login(Request $request, Response $response): Response
    {
        $datos = $this->leerCuerpo($request);

        return $this->ejecutar($response, 'Inicio de sesion exitoso', fn() => $this->servicio->login($datos));
    }

    // POST /auth/logout (protegido por AuthMiddleware)
    public function logout(Request $request, Response $response): Response
    {
        $auth = $request->getAttribute('auth_user');

        return $this->ejecutar($response, 'Sesion cerrada correctamente', function () use ($auth) {
            $this->servicio->logout((int) $auth['id']);
            return null;
        });
    }

    // GET /auth/validate (protegido por AuthMiddleware)
    public function validar(Request $request, Response $response): Response
    {
        $auth = $request->getAttribute('auth_user');

        return $this->ejecutar($response, 'Sesion valida', fn() => [
            'usuario' => $this->servicio->validar((int) $auth['id']),
        ]);
    }

    // Devuelve el cuerpo JSON como arreglo (vacio si no vino o no era valido)
    private function leerCuerpo(Request $request): array
    {
        $cuerpo = $request->getParsedBody();

        return is_array($cuerpo) ? $cuerpo : [];
    }

    // Corre la accion del servicio y convierte errores de dominio en JSON de error
    private function ejecutar(Response $response, string $mensaje, callable $accion, int $estado = 200): Response
    {
        try {
            $data = $accion();
        } catch (ReglaNegocioException $e) {
            return $this->json->error($response, $e->getMessage(), $e->getCode());
        }

        return $this->json->exito($response, $mensaje, $data, $estado);
    }
}
