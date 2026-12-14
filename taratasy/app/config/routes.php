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
use App\Controller\CommandeController;
use App\Middleware\SecurityHeadersMiddleware;
use App\Middleware\AuthMiddleware;
use App\Middleware\RoleMiddleware;
use App\Middleware\AdminMiddleware;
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

    // Consultation et création : gestionnaire et administrateur
    $router->get('/create', [ClientController::class, 'create']);
    $router->post('', [ClientController::class, 'store']);
    $router->get('', [ClientController::class, 'index']);
    $router->get('/@id', [ClientController::class, 'show']);

    // Modification et suppression : administrateur uniquement
    $router->group('/@id', function (Router $router) {

        $router->get('/edit', [ClientController::class, 'edit']);
        $router->post('', [ClientController::class, 'update']);
        $router->post('/delete', [ClientController::class, 'destroy']);

    }, [
        AdminMiddleware::class
    ]);

}, [
    SecurityHeadersMiddleware::class,
    AuthMiddleware::class,
    RoleMiddleware::class
]);

$router->group('/commandes', function (Router $router) {

    $router->get('', [CommandeController::class, 'index']);
    $router->get('/@id', [CommandeController::class, 'show']);

}, [
    SecurityHeadersMiddleware::class,
    AuthMiddleware::class,
    RoleMiddleware::class
]);
