
<?php

/**
 * Application routes.
 *
 * @var \flight\net\Router $router
 * @var \flight\Engine<object> $app
 * @var \App\Utils\Config $config
 */

use App\Controller\HomeController;
use App\Controller\PostController;
use App\Controller\ClientController;
use App\Controller\AuthController;
use App\Middleware\SecurityHeadersMiddleware;
use App\Middleware\AuthMiddleware;
use App\Middleware\RoleMiddleware;
use App\Utils\DatabaseFactory;
use flight\net\Router;

// ==========================================
// ROUTES PUBLIQUES
// ==========================================

$router->group('', function (Router $router) {

    // Inscription
    $router->get('/register', [AuthController::class, 'registerForm']);
    $router->post('/register', [AuthController::class, 'register']);

    // Connexion
    $router->get('/', [AuthController::class, 'loginForm']);
    $router->post('/', [AuthController::class, 'login']);

    // Déconnexion
    $router->post('/logout', [AuthController::class, 'logout']);

}, [
    SecurityHeadersMiddleware::class
]);

// ==========================================
// ROUTES CLIENTS (AUTHENTIFICATION REQUISE)
// ==========================================

$router->group('/clients', function (Router $router) {

    $router->get('/create', [ClientController::class, 'create']);
    $router->post('', [ClientController::class, 'store']);

    $router->get('', [ClientController::class, 'index']);
    $router->get('/@id/edit', [ClientController::class, 'edit']);
    $router->post('/@id', [ClientController::class, 'update']);
    $router->post('/@id/delete', [ClientController::class, 'destroy']);
    $router->get('/@id', [ClientController::class, 'show']);

}, [
    SecurityHeadersMiddleware::class,
    AuthMiddleware::class,
    RoleMiddleware::class
]);
