<?php
declare(strict_types=1);

// NAMESPACE
namespace drinkit\view;


use Slim\Container;

use drinkit\view\VueRender;


class VueGestionCocktail
{

    private $container;

    /**
     * Constructeur
     * @param Container $c
     */
    public function __construct(Container $c)
    {
        $this->container = $c;
    }

    /**
     * Methode qui permet d'avoir l'ensemble de la liste des cocktail qui sont dans la base de donnees
     * @param $listeC
     * @return string
     */
    private function htmlListeCocktail($listeC, $arbo = null, $parent = null): string
    {


        $arborenscence = "";
        if ($arbo == null && $parent == null) { //si ils sont null la personne fait une recherche avec la barre

        } else {

            $affichArbo = ""; //string qui affiche les parents de l'arborescence
            $parentMemoire = ""; //string qui ira dans le passages de variable
            foreach ($parent as $row) {
                $affichArbo .= <<<END
<a href="{$this->container->router->pathFor("ListeCocktail")}?arbo=$parentMemoire$row">$row</a> > 
END;
                $parentMemoire .= "$row;";
            }

            $arborenscence .= <<<END
                <p>$affichArbo </p>
                <ul style="list-style-type: '>'";>
               END;
            foreach ($arbo as $row) {
                $arborenscence .= <<<END
                <li>  <a href="{$this->container->router->pathFor("ListeCocktail")}?arbo=$parentMemoire${row['name']}">${row['name']}</a></li>
            END;

            }
            $arborenscence .= "</ul>";
        }


        //form pour la barre de recherche
        $res = <<<END
<form id="auto-suggest" action="{$this->container->router->pathFor('ListeCocktail')}" method="post">
<input type="text" class="search" name="search" value="Rechercher..." onfocus="if(this.value=='Rechercher...')this.value=''" onblur="if(this.value=='')this.value='Rechercher...'" autocomplete="off"/>
    <ul class="suggestions">
    
    </ul>
</form>



$arborenscence 
</ul>
    <div class="container text-center">
        <div class="row">
   

END;
        $i = 0;// initialisation pour faire les row
        foreach ($listeC as $row) {
            //pour avoir le path de l'image on utilise la methode avoirPathImg
            $pathfichier = $this->avoirPathImg($row['title']);

            $res .= <<<END
        <div class="col" onclick="location.href='{$this->container->router->pathFor('DescriCocktail', ['id' => $row['id']])}'" style="padding-top: 25px">
                        <div class="card" style="width: 14rem;">
                 <ul class="list-group list-group-flush">
                    <li class="list-group-item"> <img src="$pathfichier"  class="card-img-top" height="150px" alt="{$row['title']}"></li>
                    <li class="list-group-item"> <h6 class="card-title">{$row['title']}</h6></li>
                  </ul>


                </div>
                
              
        </div>

END;
            if ($i == 2) {
                $res .= "</div>
                  <div class='row'>";
                $i = 0;
            } else {
                $i++;
            }

        }

        $res .= <<<END
            </div>  
        END;// ajout fin de div pour box
        return $res;
    }

    /**
     * Methode qui permet d'afficher la description d'un cocktail donne en parametre
     * @param $cocktail
     * @param $like true si il est dans le panier, sinon false
     * @return string
     */
    private function htmlDescriptionCocktail($cocktail, $like): string
    {
        //conversion de binaire en string
        $binaries = explode(' ', $cocktail['composition']);
        $composition = null;
        foreach ($binaries as $binary) {
            $composition .= pack('H*', dechex(bindec($binary)));
        }

        //conversion de binaire en string
        $binaries2 = explode(' ', $cocktail['preparation']);

        $preparation = null;
        foreach ($binaries2 as $binary) {
            $preparation .= pack('H*', dechex(bindec($binary)));
        }


        //liste des aliments
        $indexAlim = "<ul>";
        foreach ($cocktail['indexA'] as $aliments) {

            $indexAlim .= "<li>" . $aliments['name'] . "</li>";
        }
        $indexAlim .= "</ul>";


        //pour avoir le path de l'image on utilise la methode avoirPathImg
        $pathfichier = $this->avoirPathImg($cocktail['title']);

        $panier="";
        if($like==true){
            //le cocktail est dans le panier
            $panier="<strong>élément déjà dans le panier</strong>";
        } else {
            //n'est pas dans le panier on peut avoir le boutton pour l'ajoute
            $panier=<<<END
               <a href="{$this->container->router->pathFor('ajoutPanier', ['id'=> $cocktail['id']])}" class="btn btn-primary">Ajouter au panier</a>

END;

        }


        $res = <<<END
        <div>
                <h3>{$cocktail['title']}</h3>
                 
                 <strong>$composition<br></strong>
              
                 <p>$preparation</p>
                 <ul>
                 $indexAlim
                </ul>
              <br>
               <img src=$pathfichier width="120px" height="120px"> 
               $panier
        </div>
END;

        return $res;
    }

    /**
     * Methode qui permet d'avoir le path complet pour une image
     * @param string $titre
     * @return string
     */
    private function avoirPathImg(string $titre)
    {
        //titre du fichier
        $titleImg = str_replace(" ", "_", $titre); //on enlve les espaces
        $titleImg = str_replace("ï", "i", $titleImg); //on enlve les ï
        $titleImg = str_replace("'", "", $titleImg); //on enlve les '
        $titleImg = str_replace("ñ", "n", $titleImg); //on enlve les ñ

        //on regarde si le fichier existe
        if (!file_exists(__DIR__ . "/../../Photos/" . $titleImg . ".jpg")) {
            //existe pas on lui met une image par defauts
            $path = str_replace("index.php/", "", $this->container->router->pathFor('ListeCocktail'));
            $pathfichier = $path . "Photos\\no_photo.png";
        } else {
            //existe on lui met l'image correspondante
            $path = str_replace("index.php/", "", $this->container->router->pathFor('ListeCocktail'));
            $pathfichier = $path . "Photos\\" . $titleImg . ".jpg";

        }
        return $pathfichier;
    }

    /**
     * Methode qui permet d'avoir l'affichage de la liste des cocktail qui sont dans le panier
     * @param $listeC
     * @return string
     */
    private function htmlListeCocktailPanier($listeC) : string
    {

        $res = "";
        if(empty($listeC)){
           $res.="<br><br><h5><strong>Le panier est vide</strong></h5>";
        }
        foreach ($listeC as $row) {
            //pour avoir le path de l'image on utilise la methode avoirPathImg
            $pathfichier = $this->avoirPathImg($row['title']);

            $res .= <<<END
        <div class="col" onclick="location.href='{$this->container->router->pathFor('DescriCocktail', ['id' => $row['id']])}'" style="padding-top: 25px">
              <div class="card" style="width: 14rem;">
                 <ul class="list-group list-group-flush">
                    <li class="list-group-item"> <img src="$pathfichier"  class="card-img-top" height="150px" alt="{$row['title']}"></li>
                    <li class="list-group-item"> <h6 class="card-title">{$row['title']}</h6></li>
                  </ul>
                    <a href="{$this->container->router->pathFor('suppressionPanier', ['id'=> $row['id']])}" class="btn btn-primary">Supprimer du panier</a>
              </div>
        </div>
        END;

        }


        return <<<END
<h4> Panier de l'utilisateur : </h4>
$res
END;


    }


    public function render(int $selecteur, $arg1 = null, $arg2 = null, $arg3 = null): string
    {
        $content = "";
        switch ($selecteur) {
            case 1:
            {
                $content = $this->htmlListeCocktail($arg1, $arg2, $arg3);
                break;
            }
            case 2:
            {
                $content = $this->htmlDescriptionCocktail($arg1, $arg2);
                break;
            }

            case 3:
            {
                $content = $this->htmlListeCocktailPanier($arg1);
                break;
            }

        }
        $vue = new VueRender($this->container);
        return $vue->render($content);
    }
}