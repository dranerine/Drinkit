<?php

declare(strict_types=1);

// NAMESPACE
namespace drinkit\controler;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Container;

use drinkit\view\VueGestionCompte;


class ControlerGestionCompte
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
    public function AffichageConnexionCompte(Request $rq, Response $rs, array $args): Response
    {
        $vue = new VueGestionCompte($this->container);
        if ($rq->isPost() && sizeof($args) == 2) {
            //on teste si le login est valide
            if ($this->loginValide(filter_var($args['login'], FILTER_SANITIZE_STRING)) == false) {
                //Login bon
                $sql = 'SELECT mdp FROM User where idUser = :id'; // on cherche le mot de passe correspondant
                $stmt = $this->pdo->prepare($sql);
                $stmt->bindParam(':id', $args['login']);
                $stmt->execute();

                $r = $stmt->fetch(\PDO::FETCH_ASSOC);

                // on regarde si le mot de passe est bon
                $psw = filter_var($args['psw'], FILTER_SANITIZE_STRING);
                if (password_verify($psw, $r['mdp']) == true) {
                    //Password bon

                    session_start();
                    $_SESSION['login'] = $args['login'];
                    $rs = $rs->withRedirect($this->container->router->pathFor('ListeCocktail'));

                } else {
                    //Password mauvais on reaffiche le formulaire avec disant mauvais mdp
                    $rs->getBody()->write($vue->render(1, "Mot de passe mauvais veuillez réessayer"));

                }
            } else {
                //Login Mauvais on reaffiche le formulaire avec disant mauvais login
                $rs->getBody()->write($vue->render(1, "Login mauvais veuillez réessayer"));

            }
        } else {
            // on est dans un GET
            $rs->getBody()->write($vue->render(1));
        }


        return $rs;
    }

    /**
     * Methode qui permet d'affiche le formulaire de creation en get et en post de l'inserer dans la base
     * @param Request $rq
     * @param Response $rs
     * @param array $args
     * @return Response
     */
    public function AffichageCreationCompte(Request $rq, Response $rs, array $args): Response
    {
        $vue = new VueGestionCompte($this->container);

        //si c'est un post et qu'il y a 6 arguments
        if ($rq->isPost() && sizeof($args) == 6) {
            //teste du login pour voir si il est bon
            if ($this->loginValide(filter_var($args['login'], FILTER_SANITIZE_STRING)) == true) {

                //ajout dans la bdd
                $stmt = $this->pdo->prepare("Insert into User (idUser, nom, prenom, mail, numtel, mdp) Values (:id, :nom, :prenom, :mail, :numtel, :mdp)");
                //insertion des donnees en regardant si il n'y a pas d'injection de code
                $id = filter_var($args['login'], FILTER_SANITIZE_STRING);
                $stmt->bindParam('id', $id);
                $nom = filter_var($args['nom'], FILTER_SANITIZE_STRING);
                $stmt->bindParam('nom', $nom);
                $prenom = filter_var($args['prenom'], FILTER_SANITIZE_STRING);
                $stmt->bindParam('prenom', $prenom);
                $mail = filter_var($args['email'], FILTER_SANITIZE_STRING);
                $stmt->bindParam('mail', $mail);
                $numtel = str_replace(" ", "", filter_var($args['numtel'], FILTER_SANITIZE_NUMBER_INT)); //on enleve les espaces
                $stmt->bindParam('numtel', $numtel);
                $mdp = password_hash(filter_var($args['psw'], FILTER_SANITIZE_STRING), PASSWORD_DEFAULT);
                $stmt->bindParam('mdp', $mdp);

                $result = $stmt->fetchAll();

                //on ouvre une session
                session_start();
                $_SESSION['login'] = $id;
                //redirection vers l'accueil
                $rs = $rs->withRedirect($this->container->router->pathFor('ListeCocktail'));

            } else {
                //Login deja dans la bdd, on affiche un message disant qu'il existe deja
                $rs->getBody()->write($vue->render(2, "Login déjà présent présent dans la base de données"));
            }
        } else {
            // on est dans un GET
            $rs->getBody()->write($vue->render(2));
        }

        return $rs;
    }


    /**
     * Methode qui deconnecte l'utilisateur
     * @param Request $rq
     * @param Response $rs
     * @param array $args
     * @return Response
     */
    public function deconnexionCompte(Request $rq, Response $rs, array $args): Response
    {
        //on detruit la session
        session_destroy();
        $rs = $rs->withRedirect($this->container->router->pathFor('ListeCocktail'));
        return $rs;
    }

    /**
     * Fonction 17
     * Methode privée qui teste si le login existe ou non
     * retourne un boolean
     */
    private function loginValide(string $login): bool
    {

        $sql = 'SELECT count(idUser) as idUser FROM User where idUser = :id'; // on prend le cocktail correspondant a l'id
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $login);
        $stmt->execute();


        $r = $stmt->fetch(\PDO::FETCH_ASSOC);
        if ($r['idUser'] == 0) return true;
        else return false;
    }


    /**
     * Methode qui permet d'affiche le formulaire de creation en get et en post de l'inserer dans la base
     * @param Request $rq
     * @param Response $rs
     * @param array $args
     * @return Response
     */
    public function AffichageModifCompte(Request $rq, Response $rs, array $args): Response
    {
        //on regarde si la personne est connectee
        $val = isset($_SESSION['login']);
        if ($val == 1) { //elle est connectee
            $vue = new VueGestionCompte($this->container);

            //si c'est un post et qu'il y a 6 arguments
            if ($rq->isPost() && sizeof($args) == 7) {
                //teste du login pour voir si il est bon
                if ($this->loginValide(filter_var($args['login'], FILTER_SANITIZE_STRING)) == true) {
                    var_dump($args);

                    $sql = "Update User Set idUser = :idUser, nom = :nom, prenom = :prenom, mail= :mail, numtel = :numtel, mdp= :mdp where idUser = :id";
                    //maj dans la bdd
                    $stmt = $this->pdo->prepare($sql);
                    //insertion des donnees en regardant si il n'y a pas d'injection de code
                    $stmt->bindParam('id', $_SESSION['login']);

                    $id = filter_var($args['login'], FILTER_SANITIZE_STRING);
                    $stmt->bindParam('idUser', $id);
                    $nom = filter_var($args['nom'], FILTER_SANITIZE_STRING);
                    $stmt->bindParam('nom', $nom);
                    $prenom = filter_var($args['prenom'], FILTER_SANITIZE_STRING);
                    $stmt->bindParam('prenom', $prenom);
                    $mail = filter_var($args['email'], FILTER_SANITIZE_STRING);
                    $stmt->bindParam('mail', $mail);
                    $numtel = str_replace(" ", "", filter_var($args['numtel'], FILTER_SANITIZE_NUMBER_INT)); //on enleve les espaces
                    $stmt->bindParam('numtel', $numtel);
                    if ($args['psw'] == "") {
                        //n'a pas remplit le formulaire du nouveau mdp
                        $stmt->bindParam('mdp', $args['ancienpsw']);
                    } else { //formulaire nouv mdp remplit
                        $mdp = password_hash(filter_var($args['psw'], FILTER_SANITIZE_STRING), PASSWORD_DEFAULT);
                        $stmt->bindParam('mdp', $mdp);
                    }


                    $stmt->execute();

                    //redirection vers l'accueil
                    $rs = $rs->withRedirect($this->container->router->pathFor('ListeCocktail'));

                } else {
                    //Login deja dans la bdd, on affiche un message disant qu'il existe deja
                    $rs->getBody()->write($vue->render(3, "Login déjà présent présent dans la base de données"));
                }
            } else {
                // on est dans un GET

                //select pour avoir les info du compte
                $sql = 'SELECT * FROM User where idUser = :id';
                $stmt = $this->pdo->prepare($sql);
                $stmt->bindParam(':id', $_SESSION['login']);
                $stmt->execute();
                $r = $stmt->fetch(\PDO::FETCH_ASSOC);


                $rs->getBody()->write($vue->render(3, $r));
            }

        } else {
            //elle n'est pas connectee redirection
            $rs = $rs->withRedirect($this->container->router->pathFor('ListeCocktail'));

        }


        return $rs;
    }

    /**
     * Methode qui supprime l'utilisateur
     * @param Request $rq
     * @param Response $rs
     * @param array $args
     * @return Response
     */
    public function suppressionCompte(Request $rq, Response $rs, array $args): Response
    {
        //on supprime le tuple
        $sql = 'Delete FROM User where idUser = :id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $_SESSION['login']);
        $stmt->execute();

        //on detruit la session
        session_destroy();
        $rs = $rs->withRedirect($this->container->router->pathFor('ListeCocktail'));
        return $rs;
    }


}
