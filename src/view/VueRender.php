<?php
declare(strict_types=1);

// NAMESPACE
namespace drinkit\view;

// IMPORTS
use Slim\Container;

/**
* Classe VueRender
*
*/
class VueRender
{

private $container;

public function __construct(Container $c)
{
$this->container = $c;
}


/**
* Fonction qui retourne l'affichage général du site web
* @param $content Container
* @return string String: texte html, contenu global de chaque page
*/
public function render(String $content) :string{


    // on regarde si la personne est connectee
    $val = isset($_SESSION['login']);
    $connect="Pas connecter";
    $compte="";
    if ($val==1) { //elle est connectee
        $connect="Utilisateur connecté";
        //ajout des lien fait pour les utilisateurs connectes
        $compte= <<<END
<a href={$this->container->router->pathFor("deconnexion")}><p>Se déconnecter</p></a>
<a href={$this->container->router->pathFor("modifCompte")}><p>Paramètre compte</p></a>


END;

    }
    $pathRacineCss =  str_replace("index.php/", "", $this->container->router->pathFor('ListeCocktail'))."css\\style.css";
    $pathRacineJs =  str_replace("index.php/", "", $this->container->router->pathFor('ListeCocktail'))."js\\index.js";

    return <<<END
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Drinkit</title>
    
    <link rel="stylesheet" href=$pathRacineCss>
     <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="$pathRacineJs"></script>
   

</head>
<body>
<p>$connect</p>
$compte
<a href={$this->container->router->pathFor("Connexion")}><p>Se connecter</p></a>
<a href={$this->container->router->pathFor("CreationCompte")}><p>Créer un compte</p></a>


    $content
       
</body>
</html>
END;
}

}