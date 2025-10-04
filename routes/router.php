<?php

use Phroute\Phroute\Dispatcher;
use Phroute\Phroute\RouteCollector;
use App\Controller\AuthController;

$router = new RouteCollector();

$router ->get('/', [AuthController::class, 'loginForm']);
$router ->post('/register', [AuthController::class, 'register']);

$router->get('/login', [AuthController::class, 'loginForm']); // para el formulario de login
$router ->post('/login', [AuthController::class, 'login']);





       $dispatch = new Dispatcher($router->getData());

    $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
    $requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    // Quitar el base path si existe
    if ($basePath !== '' && strpos($requestPath, $basePath) === 0) {
        $requestPath = substr($requestPath, strlen($basePath));
    }

    // Quitar el nombre del script (index.php) si está presente al inicio
    $scriptName = '/' . basename($_SERVER['SCRIPT_NAME']);
    if (strpos($requestPath, $scriptName) === 0) {
        $requestPath = substr($requestPath, strlen($scriptName));
    }

    // Asegurarse de que la ruta no sea cadena vacía
    if ($requestPath === '') {
        $requestPath = '/';
    }

    echo $dispatch->dispatch($_SERVER['REQUEST_METHOD'], $requestPath);

?>