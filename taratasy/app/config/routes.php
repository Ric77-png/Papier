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
use App\Controller\ProductController;
use App\Controller\CategoryController;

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

<<<<<<< HEAD
$router->group('/commandes', function (Router $router) {

    $router->get('', [CommandeController::class, 'index']);
    $router->get('/@id', [CommandeController::class, 'show']);

}, [
    SecurityHeadersMiddleware::class,
    AuthMiddleware::class,
    RoleMiddleware::class
]);
=======
// Routes pour les produits 
$router->group('/products', function (Router $router) {
    $router->get('', [ProductController::class, 'index']);
    $router->get('/create', [ProductController::class, 'create']);
    $router->post('', [ProductController::class, 'store']);
    

    $router->get('/@id/edit', [ProductController::class, 'edit']);
    $router->post('/@id', [ProductController::class, 'update']);
    $router->post('/@id/delete', [ProductController::class, 'destroy']);
}, [
    SecurityHeadersMiddleware::class,
    AuthMiddleware::class
]);

// Routes pour les catégories 
$router->group('/categories', function (Router $router) {
    $router->get('', [CategoryController::class, 'index']);
    $router->get('/create', [CategoryController::class, 'create']);
    $router->post('', [CategoryController::class, 'store']);
    
    
    $router->get('/@id/edit', [CategoryController::class, 'edit']);
    $router->post('/@id', [CategoryController::class, 'update']);
    $router->post('/@id/delete', [CategoryController::class, 'destroy']);
}, [
    SecurityHeadersMiddleware::class,
    AuthMiddleware::class
]);
>>>>>>> 91490c0c902accd6fe838a7ae840e7ae7f2f4266
