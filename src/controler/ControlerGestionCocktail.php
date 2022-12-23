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

    /**
     * Contructeur
     * @param Container $container
     */
    public function __construct(Container $container)
    {
        $this->container = $container;

        //initialisation de la bdd
        $pathSqlLite = __DIR__.'/../db/drinkIt.db'; // path complet du .db
        $this->pdo = new \PDO("sqlite:".$pathSqlLite);

    }


    /**
     * @param Request $rq
     * @param Response $rs
     * @param array $args
     * @return Response
     */
    public function AffichageListeC(Request $rq, Response $rs, array $args): Response
    {

        $sql ='SELECT * FROM Recipe'; //on select l'ensemle des cocktail

        $vue = new VueGestionCocktail($this->container);
        $rs->getBody()->write($vue->render(1, $this->pdo->query($sql) ));
        return $rs;
    }

    /**
     * @param Request $rq
     * @param Response $rs
     * @param array $args
     * @return Response
     */
    public function AffichageDescrptionC(Request $rq, Response $rs, array $args): Response
    {

        $sql ='SELECT * FROM RecipeIndex';
        foreach ($this->pdo->query($sql) as $row){
            //echo "{$row['ingredient_id']} ; {$row['recipe_id']}\n";
        }

        $id = intval($args['id']);

        //pour avoir la description du cocktail
        $sql ='SELECT * FROM Recipe where id = :id'; // on prend le cocktail correspondant a l'id
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id',$id);
        $stmt->execute();


        $result = $stmt->fetch(\PDO::FETCH_ASSOC);

        //pour avoir les id des aliments utilises par le cocktail
        $sql ='SELECT ingredient_id FROM RecipeIndex where recipe_id = :id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id',$id);
        $stmt->execute();

        $tab = [];
        $i=0;
        foreach ($stmt as $alim){
            //pour avoir les aliments utilises par le cocktail
            $sql ='SELECT name FROM Ingredient where id = :id';
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':id',$alim['ingredient_id']);
            $stmt->execute();
            $r = $stmt->fetch(\PDO::FETCH_ASSOC);
            $tab[$i] = $r; //on met le resultat dans un tableau

            $i++; // incrementation
        }



        //ajout des aliments dens result
        $result['indexA'] = $tab;

        $vue = new VueGestionCocktail($this->container);
        $rs->getBody()->write($vue->render(2, $result ));
        return $rs;
    }
}