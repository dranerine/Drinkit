<?php
declare(strict_types=1);

// NAMESPACE
namespace drinkit\view;


use Slim\Container;

use drinkit\view\VueRender;


class VueGestionCocktail
{

    private $container;


    public function __construct(Container $c)
    {
        $this->container = $c;
    }

    private function htmlListeCocktail($listeC): string
    {

        $res=" <div class='box'>";
        foreach ( $listeC as $row){
            //titre du fichier
            $titleImg= str_replace(" ", "_", $row['title']); //on enlve les espaces
            $titleImg= str_replace("ï", "i", $titleImg); //on enlve les ï
            $titleImg= str_replace("'", "", $titleImg); //on enlve les '
            $titleImg= str_replace("ñ", "n", $titleImg); //on enlve les ñ

            //on regarde si le fichier existe
            if(!file_exists(__DIR__."/../../Photos/".$titleImg.".jpg")){
                //existe pas on lui met une image par defauts
                $pathfichier="{$this->container->router->pathFor('ListeCocktail')}Photos\\no_photo.png";
            } else {
                //existe on lui met l'image correspondante
                $pathfichier = "{$this->container->router->pathFor('ListeCocktail')}Photos\\".$titleImg.".jpg";

            }



            $res.= <<<END
        <div>
                <p>{$row['title']}</p>
              <br>
               <img src=$pathfichier width="120px" height="120px"> 
        </div>

END;

        }

        $res.="</div>";// ajout fin de div pour box
        return $res;
    }


    public function render(int $selecteur, $arg1 = null): string
    {
        $content = "";
        switch ($selecteur) {
            case 1:
            {
                $content = $this->htmlListeCocktail($arg1);
                break;
            }

        }
        $vue = new VueRender($this->container);
        return $vue->render($content);
    }
}