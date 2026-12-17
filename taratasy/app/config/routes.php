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
use App\Controller\DashboardController;
use App\Controller\ChiffreAffairesController;
use App\Controller\AdminJournalController;
use App\Controller\TrashController;
use App\Controller\ForgotPasswordController;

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
// ROUTES CLIENTS
// ==========================================

$router->group('/clients', function (Router $router) {

    // Consultation et création : gestionnaire et administrateur
    $router->get('/create', [ClientController::class, 'create']);
    $router->post('', [ClientController::class, 'store']);
    $router->get('', [ClientController::class, 'index']);
    $router->get('/@id', [ClientController::class, 'show']);

    // Modification et suppression logique : administrateur uniquement
    $router->group('/@id', function (Router $router) {

        $router->get('/edit', [ClientController::class, 'edit']);
        $router->post('', [ClientController::class, 'update']);
        $router->post('/delete', [ClientController::class, 'destroy']);

        // Suppression définitive : administrateur uniquement
        $router->post('/force-delete', [ClientController::class, 'forceDelete']);

    }, [
        AdminMiddleware::class
    ]);

}, [
    SecurityHeadersMiddleware::class,
    AuthMiddleware::class,
    RoleMiddleware::class
]);

// ==========================================
// ROUTES COMMANDES
// ==========================================

// ==========================================
// ROUTES COMMANDES
// ==========================================

$router->group('/commandes', function (Router $router) {
    $router->get('', [CommandeController::class, 'index']);

    $router->get('/create', [CommandeController::class, 'create']);

    $router->post('', [CommandeController::class, 'store']);

    // Historique : avant la route dynamique /@id
    $router->get('/historique-statuts', [
        CommandeController::class,
        'historiqueStatuts'
    ]);

    $router->post('/@id/statut', [
        CommandeController::class,
        'changerStatut'
    ]);

    $router->post('/@id/annuler', [
        CommandeController::class,
        'cancelByManager'
    ]);

    $router->get('/@id', [
        CommandeController::class,
        'show'
    ]);
}, [
    SecurityHeadersMiddleware::class,
    AuthMiddleware::class,
    RoleMiddleware::class
]);

// ==========================================
// ROUTES PRODUITS
// ==========================================

// Lecture pour tous les connectés
$router->group('/products', function (Router $router) {
    $router->get('', [ProductController::class, 'index']);
    $router->get('/@id', [ProductController::class, 'show']);
}, [
    SecurityHeadersMiddleware::class,
    AuthMiddleware::class
]);

// Écriture pour gestionnaire/administrateur
$router->group('/products', function (Router $router) {
    $router->get('/create', [ProductController::class, 'create']);
    $router->post('', [ProductController::class, 'store']);
    $router->get('/@id/edit', [ProductController::class, 'edit']);
    $router->post('/@id', [ProductController::class, 'update']);
    $router->post('/@id/delete', [ProductController::class, 'destroy']);

    // Suppression définitive : administrateur uniquement
    $router->post('/@id/force-delete', [ProductController::class, 'forceDelete']);
}, [
    SecurityHeadersMiddleware::class,
    AuthMiddleware::class,
    RoleMiddleware::class
]);

// ==========================================
// ROUTES CATEGORIES
// ==========================================

// Lecture pour tous les connectés
$router->group('/categories', function (Router $router) {
    $router->get('', [CategoryController::class, 'index']);
}, [
    SecurityHeadersMiddleware::class,
    AuthMiddleware::class
]);

// Écriture pour gestionnaire/administrateur
$router->group('/categories', function (Router $router) {
    $router->get('/create', [CategoryController::class, 'create']);
    $router->post('', [CategoryController::class, 'store']);
    $router->get('/@id/edit', [CategoryController::class, 'edit']);
    $router->post('/@id', [CategoryController::class, 'update']);
    $router->post('/@id/delete', [CategoryController::class, 'destroy']);

    // Suppression définitive : administrateur uniquement
    $router->post('/@id/force-delete', [CategoryController::class, 'forceDelete']);
}, [
    SecurityHeadersMiddleware::class,
    AuthMiddleware::class,
    RoleMiddleware::class
]);

// ==========================================
// ROUTES ACCUEIL (espace utilisateur connecté)
// ==========================================

$router->group('/accueil', function (Router $router) {

    $router->get('', [ProductController::class, 'AllProducts']);

    $router->get('/mes-commandes', [
        CommandeController::class,
        'commandeByUser'
    ]);

    $router->get('/mes-commandes/@id', [
        CommandeController::class,
        'showForUser'
    ]);

    $router->get('/mes-commandes/@id/modifier', [
        CommandeController::class,
        'editForUser'
    ]);

    $router->post('/mes-commandes/@id/modifier', [
        CommandeController::class,
        'updateForUser'
    ]);

    $router->post('/mes-commandes/@id/ajouter-produit', [
        CommandeController::class,
        'addProductForUser'
    ]);

    $router->post('/mes-commandes/@id/supprimer-ligne/@ligneId', [
        CommandeController::class,
        'deleteLineForUser'
    ]);

    $router->post('/mes-commandes/@id/annuler', [
        CommandeController::class,
        'cancelForUser'
    ]);

    // Route générique des produits : toujours à la fin.
    $router->get('/@id', [ProductController::class, 'detailProduit']);

}, [
    SecurityHeadersMiddleware::class,
    AuthMiddleware::class
]);


$router->group('/admin', function (Router $router) {

    $router->get('/tableau-de-bord', [
        DashboardController::class,
        'index'
    ]);

    $router->get('/chiffre-affaires', [
        ChiffreAffairesController::class,
        'index'
    ]);

    $router->get('/commandes-en-attente', [
        DashboardController::class,
        'commandesEnAttente'
    ]);

    $router->get('/evolution-ca', [
        DashboardController::class,
        'evolutionCA'
    ]);

    // Journal d'activité : administrateur uniquement
    $router->get('/journal', [
        AdminJournalController::class,
        'index'
    ]);

    $router->get('/commandes-en-retard', [DashboardController::class, 'commandesEnRetard']);

}, [
    SecurityHeadersMiddleware::class,
    AuthMiddleware::class,
    AdminMiddleware::class
]);


$router->group('/profil', function (Router $router) {
    $router->get('', [AuthController::class, 'profileForm']);
    $router->post('', [AuthController::class, 'updateProfile']);
    $router->post('/mot-de-passe', [
        AuthController::class,
        'changePassword'
    ]);
    $router->get('/email/verification/@token', [
        AuthController::class,
        'verifyEmailChange'
    ]);
}, [
    SecurityHeadersMiddleware::class,
    AuthMiddleware::class
]);

$router->group('/verification-email', function (Router $router) {

    // Demander un nouveau lien
    $router->get('/renvoyer', [
        AuthController::class,
        'resendVerificationForm'
    ]);

    $router->post('/renvoyer', [
        AuthController::class,
        'resendVerificationLink'
    ]);

    // Informations sur la vérification
    $router->get('', [
        AuthController::class,
        'verificationInfo'
    ]);

    // Vérifier l'adresse email avec le token
    // Toujours laisser cette route à la fin.
    $router->get('/@token', [
        AuthController::class,
        'verifyEmail'
    ]);

}, [
    SecurityHeadersMiddleware::class
]);


$router->get('/mot-de-passe-oublie', [ForgotPasswordController::class, 'requestForm']);
$router->post('/mot-de-passe-oublie', [ForgotPasswordController::class, 'request']);
$router->get('/reinitialiser/@token', [ForgotPasswordController::class, 'resetForm']);
$router->post('/reinitialiser', [ForgotPasswordController::class, 'reset']);

$router->group('/admin/corbeille', function (Router $router) {
    $router->get('', [TrashController::class, 'index']);
    $router->post('/@type/@id/restaurer', [TrashController::class, 'restore']);
}, [
    SecurityHeadersMiddleware::class,
    AuthMiddleware::class,
    AdminMiddleware::class
]);

$router->group('/admin/corbeille', function (Router $router) {
    $router->post('/@type/@id/supprimer', [TrashController::class, 'forceDelete']);
}, [
    SecurityHeadersMiddleware::class,
    AuthMiddleware::class,
    AdminMiddleware::class
]);
