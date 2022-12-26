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

        if (isset($_GET['arbo'])) { // la personne navigue dans l'arborescence
            //arborescence

            // tableau des parent de l'arborescence
            $parts = [];
            $tok = strtok($_GET['arbo'], ";");
            while ($tok !== false) {
                $parts[] = $tok;
                $tok = strtok(";");
            }
            //Methode qui permet d'avoir les enfants du parametre
            $arbo = $this->avoirArborescence($parts[count($parts) - 1]);

            //liste cocktail du dernier du tableau
            $tabFinal = $this->avoirListeRecette($parts[count($parts) - 1]);


            $rs->getBody()->write($vue->render(1, $tabFinal, $arbo, $parts));

        } elseif ($rq->isPost()) { //post la personne a fait une recherche

            //Methode qui liste toutes les cocktail en fonction du parametre
            $tabFinal = $this->avoirListeRecette($args['search']);


            $rs->getBody()->write($vue->render(1, $tabFinal, null, null));
        } else { // get
            $sqlRec = 'SELECT * FROM Recipe'; //on select l'ensemble des cocktails

            $r = $this->avoirArborescence("Aliment");


            $rs->getBody()->write($vue->render(1, $this->pdo->query($sqlRec), $r, array("Aliment")));
        }
        return $rs;


    }

    /**
     * Methode qui permet d'avoir une liste de cocktail en fonction du parametre
     * que ce soit un nom de cocktail ou bien un nom d'aliment
     * @param $search
     * @return array
     */
    private function avoirListeRecette($search)
    {
        //select pour savoir si la recherche est un cocktail
        $sql = "SELECT * FROM Recipe where title Like :titre";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':titre', "$search%");
        $stmt->execute();
        $r = $stmt->fetchAll(\PDO::FETCH_ASSOC);


        //select pour avoir l'id de l'aliment et savoir si il est dedans
        $sql = "SELECT id FROM Ingredient where name Like :name";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':name', "$search%"); //on recherche le mot plus la suite avec %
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

        return $tabFinal;
    }

    /**
     * Methode qui permet d'avoir les aliments enfant de l'aliment passe en parametre
     * @param $parent
     * @return array|false
     */
    private function avoirArborescence($parent)
    {
        //arborescence

        //select qui donne le nom de tout les aliements enfant de l'aliment donnees en parametre
        $sql = "SELECT name FROM Ingredient Inner join IngredientHerarchy on Ingredient.id = IngredientHerarchy.ingredient_id where parent_ingredient =  ( Select id from Ingredient where name = :name )";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':name', $parent);

        $stmt->execute();
        $r = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        return $r;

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

        //on regarde si le cocktail est deja dans son panier ou non pour disable ou non le bouton ajout panier
        $val = isset($_SESSION['login']);
        if ($val == 1) { //elle est connectee


            //suppr dans la table likes
            $sql = 'Select count(idUser) as like FROM Likes where idrecipe = :id';
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam('id', $id);
            $stmt->execute();
            $res = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            if ($res[0]['like'] != 0) {
                //le cocktail est deja dans le panier
                $like = true;
            } else {
                //le cocktail n'est pas dans le panier
                $like = false;
            }


        } else { //cookie

            if(isset($_COOKIE['panier'])){ //cookie exite?
                $tab = json_decode($_COOKIE['panier'], true); //tab avec les cocktail en cookie




                $key= array_search($id, $tab); //on cherche si la cle est dans le tableau

                if($key ==false){
                    $like=false;
                } else {
                    $like = true;
                }
            } else {
                $like=false;
            }

        }


        $vue = new VueGestionCocktail($this->container);
        $rs->getBody()->write($vue->render(2, $result, $like));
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

    /**
     * Methode qui ajoute un cocktail dans le panier de l'utilisateur
     * Si l'utilisateur est connecte le panier sera enregistrer dans la table Likes
     * sinon il sera enregistrer sous forme d'un cookie
     * @param Request $rq
     * @param Response $rs
     * @param array $args
     * @return Response
     */
    public function ajoutCocktailPanier(Request $rq, Response $rs, array $args): Response
    {

        // on regarde si la personne est connectee
        $val = isset($_SESSION['login']);
        if ($val == 1) { //elle est connectee

            //ajout dans la table likes
            $sql = 'Insert into Likes (idUser, idrecipe) Values (?,?)';
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(1, $_SESSION['login']);
            $stmt->bindParam(2, $args['id']);
            $stmt->execute();

        } else {
            //ajout dans un cookie

            if (isset($_COOKIE['panier'])) { //on regarde si il existe deja un panier
                $tab = json_decode($_COOKIE['panier'], true);
                array_push($tab, $args['id']);
                setcookie("panier", json_encode($tab), time() + 3600, "/");

            } else { //on va creer le cookie
                $tab = array($args['id']);
                setcookie("panier", json_encode($tab), time() + 3600, "/");

            }
        }
        $rs = $rs->withRedirect($this->container->router->pathFor('ListeCocktail'));

        return $rs;

    }

    /**
     * Methode qui supprime le cocktail en paramettre, de la bdd ou du cookie
     * @param Request $rq
     * @param Response $rs
     * @param array $args
     * @return Response
     */
    public function supprCocktailPanier(Request $rq, Response $rs, array $args): Response
    {

        // on regarde si la personne est connectee
        $val = isset($_SESSION['login']);
        if ($val == 1) { //elle est connectee

            //suppr dans la table likes
            $sql = 'Delete FROM Likes where idrecipe = :recette';
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam('recette', $args['id']);
            $stmt->execute();

        } else {
            //suppr cookie

            $tab = json_decode($_COOKIE['panier'], true); //tab avec les cocktail en cookie
            $key = array_search($args['id'], $tab); //on cherche la cle du cocktail que l'on veut enlever
            unset($tab[$key]);

            setcookie("panier", json_encode($tab), time() + 3600, "/");


        }
        $rs = $rs->withRedirect($this->container->router->pathFor('listeCocktailPanier'));

        return $rs;

    }

    /**
     * Methode qui affiche tout le panier de l'utilisateur
     * @param Request $rq
     * @param Response $rs
     * @param array $args
     * @return Response
     */
    public function affichageCocktailPanier(Request $rq, Response $rs, array $args): Response
    {

        // on regarde si la personne est connectee
        $val = isset($_SESSION['login']);
        if ($val == 1) { //elle est connectee


            //affichage de la recette en fonction de l'id de l'utilisateur
            $sql = 'Select id, title,composition, preparation FROM Recipe Inner join Likes on Recipe.id = Likes.idrecipe where Likes.idUser = :id';
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam('id', $_SESSION['login']);
            $stmt->execute();
            $res = $stmt->fetchAll(\PDO::FETCH_ASSOC);


        } else { //cookie

            if(isset($_COOKIE['panier'])){
                $val = json_decode($_COOKIE['panier'], true);

                $res = array();

                foreach ($val as $row) {
                    //select les recettes en fonction de l'idrecipe stocker dans le cookie
                    $sql = 'Select * FROM Recipe where id = :id';
                    $stmt = $this->pdo->prepare($sql);
                    $stmt->bindParam('id', $row);
                    $stmt->execute();
                    $r = $stmt->fetchAll();

                    $res = array_merge($res, $r);
                }
            } else {
                $res= [];
            }



        }

        $vue = new VueGestionCocktail($this->container);
        $rs->getBody()->write($vue->render(3, $res));

        return $rs;

    }
}