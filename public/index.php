<?php
date_default_timezone_set('America/Bogota');

use App\Controllers\AuthController;
use App\Middleware\AuthMiddleware;
use App\Services\AuthService;
use App\Support\ErrorHandler;
use App\Support\JsonResponse;
use Dotenv\Dotenv;
use Slim\Factory\AppFactory;

require __DIR__ . '/../vendor/autoload.php';

// Carga variables .env (DB_DATABASE=db_restaurante_auth)
Dotenv::createImmutable(__DIR__ . '/..')->safeLoad();

require __DIR__ . '/../app/Config/database.php';

// Ensamblaje de dependencias: el servicio entra al controlador por constructor (DIP)
$json = new JsonResponse();
$servicio = new AuthService();
$controlador = new AuthController($servicio, $json);

// Middlewares en orden LIFO: el ultimo que se agrega es el primero que se ejecuta
$app = AppFactory::create();
$fabrica = $app->getResponseFactory();

$auth = new AuthMiddleware($json, $fabrica);

$app->addBodyParsingMiddleware();
$app->addRoutingMiddleware();

$rutas = require __DIR__ . '/../app/Routes/api.php';
$rutas($app, $controlador, $auth);

$cors = require __DIR__ . '/../app/Config/cors.php';
$cors($app);

$errores = $app->addErrorMiddleware(true, true, true);
$errores->setDefaultErrorHandler(new ErrorHandler($json, $fabrica));

$app->run();
