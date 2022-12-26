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
    $compte="";
    if ($val==1) { //elle est connectee
        //ajout des lien fait pour les utilisateurs connectes
        $compte= <<<END
        <li class="nav-item">
          <a class="nav-link" href="{$this->container->router->pathFor("deconnexion")}">Déconnexion</a>
        </li>
         <li class="nav-item">
          <a class="nav-link" href="{$this->container->router->pathFor("modifCompte")}">Paramètre compte</a>
        </li>
        
END;

    } else {
        $compte= <<<END
        <li class="nav-item">
          <a class="nav-link" href="{$this->container->router->pathFor("Connexion")}">Connexion</a>
        </li>
         <li class="nav-item">
          <a class="nav-link" href="{$this->container->router->pathFor("CreationCompte")}">Création compte</a>
        </li>
END;

    }
    $pathRacineCss =  str_replace("index.php/", "", $this->container->router->pathFor('ListeCocktail'))."css\\style.css";
    $pathRacineJs =  str_replace("index.php/", "", $this->container->router->pathFor('ListeCocktail'))."js\\index.js";
    $pathRacineLogo =  str_replace("index.php/", "", $this->container->router->pathFor('ListeCocktail'))."Photos\\logo\\cocktail.png";

    return <<<END
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Drinkit</title>
    <link rel="icon" href="$pathRacineLogo">
    
   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>

    
    <link rel="stylesheet" href=$pathRacineCss>
     <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="$pathRacineJs"></script>
   

</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
   <a class="navbar-brand" href="{$this->container->router->pathFor("ListeCocktail")}">
      <img src="$pathRacineLogo" alt="Logo" width="30" height="24" class="d-inline-block align-text-top">
      DrinkIt
    </a>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
       $compte
        <li class="nav-item">
          <a class="nav-link" href="{$this->container->router->pathFor("listeCocktailPanier")}">Panier</a>
        </li>
      </ul>
      
    </div>
  </div>
</nav>


    $content
       
</body>
</html>
END;
}

}