<?php
declare(strict_types=1);

// NAMESPACE
namespace drinkit\view;


use Slim\Container;

use drinkit\view\VueRender;

class VueGestionCompte{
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
     * Methode qui affiche le formulaire de connection
     * @return string
     */
    private function htmlConnexion($arg = null): string
    {

        return <<<END
<p>Afin de se connecter, veuillez remplir ce formulaire.</p>
    <form action="" method="post">
    <strong>$arg</strong><br>
        <label for="IdUser">Login</label>
        <input type="text" name="login" required maxlength="50"><br>
        
        <label for="Mdp">Mot de passe</label>
        <input type="password" name="psw" required maxlength="20"><br>
        
        <button type="submit" class="btn btn-primary">Se connecter</button>
    </form>
END;

    }

    /**
     * Methode qui affiche le formulaire de création compte
     * @return string
     */
    private function htmlCreationCompte($arg = null): string
    {
        return <<<END
<p>Afin de créer un nouveau compte, veuillez remplir ce formulaire.</p>
    <form action="" method="post">  <br><strong>$arg</strong><br>
        <label for="IdUser">Login</label>
        <input type="text" name="login" required maxlength="50"><br>
        
        <label for="Mdp">Mot de passe</label>
        <input type="password" name="psw" required maxlength="20"><br>
        
         <label for="Email">Email</label>
        <input type="email" name="email" required maxlength="254"><br>
        
         <label for="Nom">Nom</label>
        <input type="text" name="nom" required maxlength="50" ><br>
        
        <label for="Prenom">Prénom</label>
        <input type="text" name="prenom" required maxlength="50" ><br>
        
        
        <label for="numtel">Numéro de téléphone</label>
        <input type="tel" name="numtel" required placeholder="0748650212"  pattern="[0-9]{2}[0-9]{2}[0-9]{2}[0-9]{2}[0-9]{2}"><br>   
        
         
        <input type="radio"  required>
        <label for="condition_gene">J'ai lu et j'accepte les <a href=''> conditions générales d'utilisation </a> et <a href=''>la politique de confidentialité </a></label><br>
        
        <button type="submit" class="btn btn-primary">Créer son compte</button>
    </form>
END;

    }


    /**
     * Methode qui affiche le formulaire de création compte
     * @return string
     */
    private function htmlModifCompte($arg): string
    {
        return <<<END
<p>Afin de modifier les informations du compte, veuillez remplir ce formulaire.</p>
    <form action="" method="post"> 
        <label for="IdUser">Login</label>
        <input type="text" name="login" value="{$arg['idUser']}" required maxlength="50"><br>
        
        <label for="Mdp">Nouveau mot de passe</label>
        <input type="text" name="psw" maxlength="20"><br>
        
         <label for="Email">Email</label>
        <input type="email" name="email" value="{$arg['mail']}" required maxlength="254"><br>
        
         <label for="Nom">Nom</label>
        <input type="text" name="nom" value="{$arg['nom']}" required maxlength="50" ><br>
        
        <label for="Prenom">Prénom</label>
        <input type="text" name="prenom" value="{$arg['prenom']}" required maxlength="50" ><br>
        
        
        <label for="numtel">Numéro de téléphone</label>
        <input type="tel" name="numtel" value="{$arg['numtel']}" required placeholder="0748650212"  pattern="[0-9]{2}[0-9]{2}[0-9]{2}[0-9]{2}[0-9]{2}"><br>   
        
        <button type="submit" name="ancienpsw" value="{$arg['mdp']}" class="btn btn-primary">Modifier information</button>
    </form>
    <br><br>
<a href={$this->container->router->pathFor("suppressionCompte")}><p>Supprimer le compte</p></a>

END;

    }


    public function render(int $selecteur, $arg1 = null): string
    {
        $content = "";
        switch ($selecteur) {
            case 1:
            {
                $content = $this->htmlConnexion($arg1);
                break;
            }
            case 2:
            {
                $content = $this->htmlCreationCompte($arg1);
                break;
            }
            case 3:
            {
                $content = $this->htmlModifCompte($arg1);
                break;
            }

        }
        $vue = new VueRender($this->container);
        return $vue->render($content);
    }
}