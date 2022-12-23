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


$app->get('/', function (Request $rq, Response $rs, array $args) use ($container): Response {
    $controleur = new ControlerGestionCocktail($container);
    return $controleur->AffichageListeC($rq, $rs, $args);
})->setName('ListeCocktail');



# On lance l'app
$app->run();