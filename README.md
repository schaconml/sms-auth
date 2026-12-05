# sms-auth — Microservicio de Autenticación (Restaurante XYZ)

Puerto: `http://127.0.0.1:8001` — Base: `db_restaurante_auth`

Stack: PHP 8+ • Slim Framework 4 • Eloquent ORM • Composer • `slim/psr7` • `vlucas/phpdotenv`.

## Instalación

```bat
cd sms-auth
composer install --no-interaction
composer dump-autoload
```

> Si `composer` no está en el PATH, usa `C:\xampp\php\composer.bat`.

Importar la base:

```sql
-- en phpMyAdmin > Importar
-- archivo: database/schema.sql
```

Crea `db_restaurante_auth` con tabla `usuarios` y 2 semillas:
`admin / admin123 (administrador)`, `empleado / empleado123 (empleado)`.

## Variables .env

Copiar `.env.example` a `.env`:

```
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_restaurante_auth
DB_USERNAME=root
DB_PASSWORD=
APP_PORT=8001
```

`vendor/`, `composer.lock` y `.env` están en `.gitignore` y no se suben.

## Encendido

```bat
php -S 127.0.0.1:8001 -t public
```

> Si `php` no está en el PATH, usa `C:\xampp\php\php.exe`.

Zona horaria: `America/Bogota` (primera línea de `public/index.php`).

## Endpoints

Formato éxito `200`: `{"status":"success","message":"...","data":{...}}`
Formato error `400/401/403/404`: `{"status":"error","error":"..."}`

### POST /auth/login (público)

Body:

```json
{ "identificador": "admin", "contrasena": "admin123" }
```

Acepta `identificador` (= `usuario` o `correo`). También acepta claves `usuario` o `correo`.
Soporta contraseñas semilla en texto plano y hash PHP.

Respuesta `200`:

```json
{
  "status": "success",
  "message": "Inicio de sesion exitoso",
  "data": {
    "token": "<token_generado>",
    "usuario": {
      "id": 1,
      "nombre": "Administrador General",
      "correo": "admin@restaurante.com",
      "usuario": "admin",
      "rol": "administrador",
      "sesion_activa": true
    }
  }
}
```

Errores: `400` campos vacíos, `401` credenciales incorrectas, `403` usuario inactivo.

### POST /auth/logout (protegido)

Cabecera: `Authorization: Bearer <token>`

Invalida la sesión: `token = NULL`, `sesion_activa = false`. Respuesta `200`.

### GET /auth/validate (protegido)

Cabecera: `Authorization: Bearer <token>`

Confirma `token + sesion_activa = 1 + estado = 'activo'`. Retorna `{"usuario": {...}}` sin `contrasena`.
Si falla: `401 {"status":"error","error":"No autorizado o sesion expirada"}`.

## Estructura

```
sms-auth/
├── composer.json, .env.example, database/schema.sql
├── public/index.php (bootstrap + LIFO: BodyParsing, Routing, Rutas, CORS, Errores)
└── app/
    ├── Config/database.php (Eloquent default)
    ├── Config/cors.php (OPTIONS + Access-Control-*)
    ├── Routes/api.php (login público, logout/validate con AuthMiddleware)
    ├── Middleware/AuthMiddleware.php (PSR-15, deja pasar OPTIONS)
    ├── Contracts/AuthServiceInterface.php
    ├── Controllers/AuthController.php (solo HTTP/PSR-7)
    ├── Services/AuthService.php (reglas + token)
    ├── Models/Usuario.php
    └── Support/JsonResponse.php + ErrorHandler.php
```
