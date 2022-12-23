<?php
$pathSqlLite = __DIR__.'/../db/drinkIt.db'; // path complet du .db
$pdo = new \PDO("sqlite:".$pathSqlLite);

if ($pdo != null) {
    echo 'Conection reussie';
    
    require_once(__DIR__."/../Donnees.inc.php");
 
   


     
    //Pour remplir la table Ingredient
    $id =0;
    foreach ($Hierarchie as $key=> $row){
        $stmt = $pdo->prepare("Insert into Ingredient (id, name) Values (:id,:name)");
        $stmt->bindParam(':name', $key );
        $stmt->bindParam(':id', $id );

        $stmt->execute();

        $id++;
    }
    //Pour remplir la table IngredientHerarch

     $pdo->query("Delete from IngredientHerarchy ");
    $id =0;
    foreach ($Hierarchie as $key=> $row){
        if($key != "Aliment"){ //Aliment n'as pas de super categorie

            // on vas recherche l'id de l'ingredient super-categorie
            $sql ='SELECT id FROM Ingredient where name = :name';
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':name', $row['super-categorie'][0] );
            $stmt->execute();

        
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

           if($result!=null){
                //insert
                
                $stmt = $pdo->prepare("Insert into IngredientHerarchy (ingredient_id, parent_ingredient) Values (?,?)");
                
                $stmt->bindParam(1, $id );
                $stmt->bindParam(2, $result['id']);
                $stmt->execute();
            }

            $id++;
            //echo "<br>".$key."---".$row['super-categorie'][0];
    
        }
    }

   

   /*
    $sql ='SELECT * FROM IngredientHerarchy';
    foreach ($pdo->query($sql) as $row){
        echo "{$row['ingredient_id']} ; {$row['parent_ingredient']}\n";
    }*/
    

    
    //Pour le tableau Recipe    
    foreach ($Recettes as $key=> $row){

        //requete prepare
        $stmt = $pdo->prepare("Insert into Recipe (id, title, composition, preparation) Values (?,?,?,?)");


        //convertion en binaire car colonne de base de donnees en blob
        $bin = "";
        for($i = 0, $j = strlen($row['ingredients']); $i < $j; $i++){
        $bin .= decbin(ord($row['ingredients'][$i])) . " ";
        }

        $bin2 = "";
        for($i = 0, $j = strlen($row['preparation']); $i < $j; $i++){
        $bin2 .= decbin(ord($row['preparation'][$i])) . " ";
        }
                
        //insertion des donnees
        $stmt->bindParam(1, $key );
        $stmt->bindParam(2, $row['titre']);
        $stmt->bindParam(3, $bin );
        $stmt->bindParam(4, $bin2);

        $stmt->execute();
        //echo "<br>".$key."---".$row['titre'];

    }
    
   



    //Pour le tableau RecipeIndex    
    foreach ($Recettes as $key=> $row){

        //requete prepare
        foreach ($row['index'] as $ing){

            $sql ='SELECT id FROM Ingredient where name = :name';
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':name', $ing);
            $stmt->execute();

        
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

           if($result!=null){
            $stmt = $pdo->prepare("Insert into RecipeIndex (recipe_id, ingredient_id) Values (?,?)");

            //insertion des donnees
            $stmt->bindParam(1, $key );
            $stmt->bindParam(2, $result['id']);
            $stmt->execute();

            
           }
        }
     

    }
   
}else {
    echo 'Erreur de connexion a la BDD';
}