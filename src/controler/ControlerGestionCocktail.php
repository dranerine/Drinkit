<?php

declare(strict_types=1);

// NAMESPACE
namespace drinkit\controler;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Container;

use drinkit\view\VueGestionCocktail;


class ControlerGestionCocktail
{


    //Attributs
    private $container;
    private $pdo;


    public function __construct(Container $container)
    {
        $this->container = $container;

        $pathSqlLite = __DIR__.'/../db/drinkIt.db'; // path complet du .db
        $this->pdo = new \PDO("sqlite:".$pathSqlLite);

    }


    public function AffichageListeC(Request $rq, Response $rs, array $args): Response
    {

        $sql ='SELECT * FROM Recipe';

        $vue = new VueGestionCocktail($this->container);
        $rs->getBody()->write($vue->render(1, $this->pdo->query($sql) ));
        return $rs;
    }
}