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
use App\Middleware\SecurityHeadersMiddleware;
use App\Utils\DatabaseFactory;
use flight\net\Router;

$router->group('', function (Router $router) use ($config) {
    $router->get('/', [HomeController::class, 'index']);

    // Posts demo requires SimplePdo (PostController). Skip when DB is disabled.
    if (DatabaseFactory::isEnabled($config)) {
        $router->get('/posts', [PostController::class, 'index']);
        $router->get('/posts/@id:[0-9]+', [PostController::class, 'show']);

        $router->group('/api', function (Router $router) {
            $router->get('/posts', [PostController::class, 'apiIndex']);
            $router->get('/posts/@id:[0-9]+', [PostController::class, 'apiShow']);
        });
    }
    
    $router->get('/hello', function () {
        echo 'Hello World!';
    });
}, [SecurityHeadersMiddleware::class]);

// ==========================================
// ROUTES CLIENTS
// ==========================================
// ATTENTION : /clients/create DOIT être avant /clients/@id

$router->get('/clients/create', [ClientController::class, 'create']); 
$router->post('/clients', [ClientController::class, 'store']);

$router->get('/clients', [ClientController::class, 'index']);
$router->get('/clients/@id/edit', [ClientController::class, 'edit']);
$router->post('/clients/@id', [ClientController::class, 'update']); 
$router->post('/clients/@id/delete', [ClientController::class, 'destroy']);

$router->get('/clients/@id', [ClientController::class, 'show']);