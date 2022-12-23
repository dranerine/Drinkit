USE drinkit;

CREATE TABLE Recipe
(
    id          INT AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(256) NOT NULL,
    composition BLOB         NOT NULL
);

CREATE TABLE Ingredient
(
    id   INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(64) NOT NULL
);

CREATE TABLE RecipeIndex
(
    recipe_id     INT,
    ingredient_id INT,
    PRIMARY KEY (recipe_id, ingredient_id),
    FOREIGN KEY (recipe_id) REFERENCES Recipe (id),
    FOREIGN KEY (ingredient_id) REFERENCES Ingredient (id)
);

CREATE TABLE IngredientHierarchy
(
    ingredient_id     INT,
    parent_ingredient INT,
    PRIMARY KEY (ingredient_id, parent_ingredient),
    FOREIGN KEY (ingredient_id) REFERENCES Ingredient (id),
    FOREIGN KEY (parent_ingredient) REFERENCES Ingredient (id)
)

 Create Table User ( 
    idUser varchar(256) NOT NULL,
    nom varchar(256),
    prenom varchar(256),
    mail varchar(256),
    numtel INT,
    mdp varchar(256) NOT NULL,
    sel varchar(256) NOT NULL, 
    Primary key (idUser)
);


Create Table Likes(
    idUser varchar(256) NOT NULL,
    idrecipe varchar(256) NOT NULL,
    PRIMARY KEY (idUser, idrecipe),
    FOREIGN KEY (idUser) REFERENCES User (idUser),
    FOREIGN KEY (idrecipe) REFERENCES Recipe (id)
);
