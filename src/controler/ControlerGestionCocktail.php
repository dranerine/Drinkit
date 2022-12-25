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
        $pathSqlLite = __DIR__ . '/../db/drinkIt.db'; // path complet du .db
        $this->pdo = new \PDO("sqlite:" . $pathSqlLite);

    }


    /**
     * @param Request $rq
     * @param Response $rs
     * @param array $args
     * @return Response
     */
    public function AffichageListeC(Request $rq, Response $rs, array $args): Response
    {
        $vue = new VueGestionCocktail($this->container);

        if ($rq->isPost()) { //post la personne a fait une recherche
            //select pour savoir si la recherche est un cocktail
            $sql = "SELECT * FROM Recipe where title Like :titre";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':titre', "${args['search']}%");
            $stmt->execute();
            $r = $stmt->fetchAll(\PDO::FETCH_ASSOC);


            //select pour avoir l'id de l'aliment et savoir si il est dedans
            $sql = "SELECT id FROM Ingredient where name Like :name";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':name', "${args['search']}%"); //on recherche le mot plus la suite avec %
            $stmt->execute();
            $res = $stmt->fetchAll(\PDO::FETCH_ASSOC);


            $tab = []; //tableau qui contient l'ensemble d'aliments liee a la recherche
            //possibiliite d'avoir plusieurs resultat
            foreach ($res as $row) {
                $tabAlim = $this->avoirListeAliment($row['id']);
                $tab = array_merge($tab, $tabAlim);
            }

            //conversion de la liste d'id d'aliment en liste de recette
            $tabNomC = $this->avoirNomRecette($tab);

            //concatenation des 2 tableau
            $tabFinal = array_merge($r, $tabNomC);

            sort($tabFinal); //trie du tableau


            //on enleve les cocktails qui sont en doublon
            $tabTmp = $tabFinal;
            $j = 1;
            foreach ($tabTmp as $col) {

                for ($i = $j; $i < count($tabTmp); $i++) {
                    if ($col['id'] == $tabTmp[$i]['id']) { // regarde si doublon
                        unset($tabFinal[$i]);
                    }
                }
                $j++;
            }


            $rs->getBody()->write($vue->render(1, $tabFinal));
        } else { // get
            $sql = 'SELECT * FROM Recipe'; //on select l'ensemle des cocktail


            $rs->getBody()->write($vue->render(1, $this->pdo->query($sql)));
        }
        return $rs;


    }

    /**
     * Methode qui permet d'avoir la liste des id des aliments lie a l'id en parametre
     * @param $arg id de l'aliment dont on recherche ces enfants
     * @return array
     */
    private function avoirListeAliment($arg)
    {
        $sql = "SELECT * FROM IngredientHerarchy  where parent_ingredient Like :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', "$arg");
        $stmt->execute();
        $r = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $tab = [];
        $i = 0;
        $tab[$i] = $arg;
        if (!empty($r)) {

            foreach ($r as $row) {


                $res = $this->avoirListeAliment($row['ingredient_id']);

                if (!empty($res)) {
                    $tab = array_merge($tab, $res);
                }

                $i++;
            }
        }
        return $tab;
    }

    /**
     * Methode qui permet d'avoir la liste des recettes a partir d'une liste d'id d'aliments
     * @param $listeId
     * @return array
     */
    private function avoirNomRecette($listeId)
    {
        $t = [];
        foreach ($listeId as $row) {
            //select des cocktail avec id des aliments
            $sql = "SELECT id, title, composition, preparation FROM Recipe Inner Join RecipeIndex on RecipeIndex.recipe_id = Recipe.id where ingredient_id Like :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':id', $row);
            $stmt->execute();
            $r = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            $t = array_merge($t, $r);

        }
        return $t;
    }

    /**
     * @param Request $rq
     * @param Response $rs
     * @param array $args
     * @return Response
     */
    public function AffichageDescrptionC(Request $rq, Response $rs, array $args): Response
    {


        $id = intval($args['id']);

        //pour avoir la description du cocktail
        $sql = 'SELECT * FROM Recipe where id = :id'; // on prend le cocktail correspondant a l'id
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();


        $result = $stmt->fetch(\PDO::FETCH_ASSOC);

        //pour avoir les id des aliments utilises par le cocktail
        $sql = 'SELECT ingredient_id FROM RecipeIndex where recipe_id = :id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        $tab = [];
        $i = 0;
        foreach ($stmt as $alim) {
            //pour avoir les aliments utilises par le cocktail
            $sql = 'SELECT name FROM Ingredient where id = :id';
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':id', $alim['ingredient_id']);
            $stmt->execute();
            $r = $stmt->fetch(\PDO::FETCH_ASSOC);
            $tab[$i] = $r; //on met le resultat dans un tableau

            $i++; // incrementation
        }


        //ajout des aliments dens result
        $result['indexA'] = $tab;

        $vue = new VueGestionCocktail($this->container);
        $rs->getBody()->write($vue->render(2, $result));
        return $rs;
    }


    /**
     * Liste de tout les aliments et de tous les cocktail
     * @param Request $rq
     * @param Response $rs
     * @param array $args
     * @return Response
     */
    public function ListeCocktailAliment(Request $rq, Response $rs, array $args)
    {

        $sql = 'SELECT title FROM Recipe'; //on select l'ensemble des cocktail
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $r = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $sql = 'SELECT name as title FROM Ingredient'; //on select l'ensemble des Ingredients
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $re = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        //combine les 2 resutlat dan un taleau
        $tab = array_merge($r, $re);
        $rs = $rs->withHeader("Content-Type", "application/json");
        $rs->getBody()->write(json_encode($tab));
        return $rs;
    }
}