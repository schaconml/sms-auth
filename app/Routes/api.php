<?php

use App\Controllers\AuthController;
use App\Middleware\AuthMiddleware;
use Slim\App;

// Solo relaciona cada ruta con su metodo del controlador, sin logica propia
// Login es publico; logout y validate llevan AuthMiddleware
return function (App $app, AuthController $controlador, AuthMiddleware $auth): void {
    $app->post('/auth/login', [$controlador, 'login']);
    $app->post('/auth/logout', [$controlador, 'logout'])->add($auth);
    $app->get('/auth/validate', [$controlador, 'validar'])->add($auth);
};
