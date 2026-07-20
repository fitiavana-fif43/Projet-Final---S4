<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'AuthController::login');

// ---------------------------------------------------------------------
// Authentification client (login automatique par numéro de téléphone)
// ---------------------------------------------------------------------
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::authentifier');
$routes->get('/logout', 'AuthController::logout');

// ---------------------------------------------------------------------
// Espace client (protégé par le filtre clientAuth)
// ---------------------------------------------------------------------
$routes->group('client', ['filter' => 'clientAuth'], static function ($routes) {
    $routes->get('solde', 'Client\DashboardController::solde');
    $routes->get('historique', 'Client\DashboardController::historique');

    $routes->get('depot', 'Client\OperationController::depot');
    $routes->post('depot', 'Client\OperationController::depotValider');

    $routes->get('retrait', 'Client\OperationController::retrait');
    $routes->post('retrait', 'Client\OperationController::retraitValider');

    $routes->get('transfert', 'Client\OperationController::transfert');
    $routes->post('transfert', 'Client\OperationController::transfertValider');

    $routes->get('envoi_multiple', 'Client\OperationController::envoiMultiple');
    $routes->post('envoi_multiple', 'Client\OperationController::envoiMultipleValider');
});

// ---------------------------------------------------------------------
// Espace opérateur (back-office)
// ---------------------------------------------------------------------
$routes->group('admin', static function ($routes) {
    $routes->get('/', 'Admin\DashboardController::index');

    $routes->get('prefixes', 'Admin\PrefixeController::index');
    $routes->post('prefixes/ajouter', 'Admin\PrefixeController::ajouter');
    $routes->post('prefixes/modifier/(:num)', 'Admin\PrefixeController::modifier/$1');
    $routes->get('prefixes/basculer/(:num)', 'Admin\PrefixeController::basculer/$1');
    $routes->get('prefixes/supprimer/(:num)', 'Admin\PrefixeController::supprimer/$1');

    $routes->get('operations', 'Admin\OperationController::index');
    $routes->post('operations/ajouter', 'Admin\OperationController::ajouterType');
    $routes->get('operations/baremes/(:num)', 'Admin\OperationController::baremes/$1');
    $routes->post('operations/baremes/(:num)/ajouter', 'Admin\OperationController::ajouterBareme/$1');
    $routes->post('operations/baremes/modifier/(:num)', 'Admin\OperationController::modifierBareme/$1');
    $routes->get('operations/baremes/supprimer/(:num)', 'Admin\OperationController::supprimerBareme/$1');

    $routes->get('gains', 'Admin\GainController::index');
    $routes->get('comptes', 'Admin\CompteController::index');

    // V2 : Autres opérateurs
    $routes->get('autres_operateurs', 'Admin\AutreOperateurController::index');
    $routes->post('autres_operateurs/ajouter', 'Admin\AutreOperateurController::ajouter');
    $routes->post('autres_operateurs/modifier/(:num)', 'Admin\AutreOperateurController::modifier/$1');
    $routes->get('autres_operateurs/basculer/(:num)', 'Admin\AutreOperateurController::basculer/$1');
    $routes->get('autres_operateurs/supprimer/(:num)', 'Admin\AutreOperateurController::supprimer/$1');

    // V2 : Montants à envoyer
    $routes->get('montants_a_envoyer', 'Admin\SettlementController::index');
    $routes->post('montants_a_envoyer/regler/(:num)', 'Admin\SettlementController::marquerRegle/$1');
});
