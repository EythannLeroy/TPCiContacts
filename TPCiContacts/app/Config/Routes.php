<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
 
$routes->get('/', 'Home::index');

$routes->get('/formContact', 'Home::formContact');

$routes->get('/monControleur', 'monControleur::index');

$routes->get('/monControleur/formulaireContact', 'monControleur::formulaireContact');


$routes->post('/monControleur/validationFormulaire', 'monControleur::validationFormulaire'); //


$routes->get('/monControleur/nombreContact', 'monControleur::nombreContact');


$routes->get('/monControleur/listeContact', 'monControleur::listeContact');

