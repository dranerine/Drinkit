<?php
declare(strict_types=1);

/**
 * Fichier principal: index.php
 * Appartient au projet drinkit
 * @author Florian Cuni, Guillaume RENARD
 */

# Chargement de l'autoload
require_once __DIR__ . '/vendor/autoload.php';


use drinkit\controler\ControlerGestionCocktail;
use drinkit\controler\ControlerGestionCompte;
use Slim\App;
use Slim\Container;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;

$config = ['settings' => ['displayErrorDetails' => true]];
$container = new Container($config);
$app = new App($container);

/**
 * Page d'accueil avec l''ensemble des cocktail
 */
$app->get('/', function (Request $rq, Response $rs, array $args) use ($container): Response {
    $controleur = new ControlerGestionCocktail($container);
    return $controleur->AffichageListeC($rq, $rs, $args);
})->setName('ListeCocktail');

$app->post('/', function (Request $rq, Response $rs, array $args) use ($container): Response {
    $controleur = new ControlerGestionCocktail($container);
    return $controleur->AffichageListeC($rq, $rs, $_POST);
})->setName('ListeCocktail');

/**
 * Page de description d'un produit
 */
$app->get('/cocktail/{id}[/]', function (Request $rq, Response $rs, array $args) use ($container): Response {
    $controleur = new ControlerGestionCocktail($container);
    return $controleur->AffichageDescrptionC($rq, $rs, $args);
})->setName('DescriCocktail');


/**
 * Page de connexion a un compte
 */
$app->get('/connexionCompte[/]', function (Request $rq, Response $rs, array $args) use ($container): Response {
    $controleur = new ControlerGestionCompte($container);
    return $controleur->AffichageConnexionCompte($rq, $rs, $args);
})->setName('Connexion');
$app->post('/connexionCompte[/]', function (Request $rq, Response $rs, array $args) use ($container): Response {
    $controleur = new ControlerGestionCompte($container);
    return $controleur->AffichageConnexionCompte($rq, $rs, $_POST);
})->setName('Connexion');


/**
 * Page de creation de compte
 */
$app->get('/creationCompte[/]', function (Request $rq, Response $rs, array $args) use ($container): Response {
    $controleur = new ControlerGestionCompte($container);
    return $controleur->AffichageCreationCompte($rq, $rs, $args);
})->setName('CreationCompte');
$app->post('/creationCompte[/]', function (Request $rq, Response $rs, array $args) use ($container): Response {
    $controleur = new ControlerGestionCompte($container);
    return $controleur->AffichageCreationCompte($rq, $rs, $_POST);
})->setName('CreationCompte');

/**
 * Deconnexion d'un compte
 */
$app->get('/deconnexion[/]', function (Request $rq, Response $rs, array $args) use ($container): Response {
    $controleur = new ControlerGestionCompte($container);
    return $controleur->deconnexionCompte($rq, $rs, $args);
})->setName('deconnexion');


/**
 * Page de modification des information d'un compte
 */
$app->get('/modifCompte[/]', function (Request $rq, Response $rs, array $args) use ($container): Response {
    $controleur = new ControlerGestionCompte($container);
    return $controleur->AffichageModifCompte($rq, $rs, $args);
})->setName('modifCompte');
$app->post('/modifCompte[/]', function (Request $rq, Response $rs, array $args) use ($container): Response {
    $controleur = new ControlerGestionCompte($container);
    return $controleur->AffichageModifCompte($rq, $rs, $_POST);
})->setName('modifCompte');


/**
 * Suppression d'un compte
 */
$app->get('/suppressionCompte[/]', function (Request $rq, Response $rs, array $args) use ($container): Response {
    $controleur = new ControlerGestionCompte($container);
    return $controleur->suppressionCompte($rq, $rs, $args);
})->setName('suppressionCompte');


/**
 * Liste des aliments et des cocktail
 */
$app->get('/ListeTout[/]', function (Request $rq, Response $rs, array $args) use ($container): Response {
    $controleur = new ControlerGestionCocktail($container);
    return $controleur->ListeCocktailAliment($rq, $rs, $args);
})->setName('CocktailAliment');



/**
 * Ajout d'un cocktail dans le panier de l'utilisateur
 */
$app->get('/ajoutPanier/{id}[/]', function (Request $rq, Response $rs, array $args) use ($container): Response {
    $controleur = new ControlerGestionCocktail($container);
    return $controleur->ajoutCocktailPanier($rq, $rs, $args);
})->setName('ajoutPanier');

/**
 * suppression d'un cocktail dans le panier de l'utilisateur
 */
$app->get('/supprPanier/{id}[/]', function (Request $rq, Response $rs, array $args) use ($container): Response {
    $controleur = new ControlerGestionCocktail($container);
    return $controleur->supprCocktailPanier($rq, $rs, $args);
})->setName('suppressionPanier');


/**
 * Affichage du panier de l'utilisateur
 */
$app->get('/AffichePanier[/]', function (Request $rq, Response $rs, array $args) use ($container): Response {
    $controleur = new ControlerGestionCocktail($container);
    return $controleur->affichageCocktailPanier($rq, $rs, $args);
})->setName('listeCocktailPanier');

# On lance l'app
session_start();
$app->run();