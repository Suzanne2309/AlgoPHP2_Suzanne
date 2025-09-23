<h1>Partie 2 Exercice 6</h1>

<p>Créer une fonction personnalisée permettant de remplir une liste déroulante à partir d'un tableau 
de valeurs.</p>

<h2>Résultat</h2>

<?php
//On crée la variable étant un tableau associatif ([]) avec les valeurs d'option pour chaque champ
$elements = ["Monsieur","Madame","Mademoiselle"];

//On crée la fonction permettant d'afficher la liste déroulante et d'afficher les valeurs du tableau $nomsInput
function alimenterListeDeroulante($elements) {
    echo "<label>Titre de civilité : </label>"; //Création du label indiquant le thème du champ
    echo "<select name='Mx'>"; //Création du champ select, donc le bouton sur lequel cliquer pour ouvrir la liste avec ses options
    forEach($elements as $options=>$option) { //Avec forEach, à chaque valeur du tableau la boucle va créer le champ d'option correspondant à la valeur ciblé
        echo "<option value='$option'>$option</option>"; //Création du champ option et affichant la valeur trouver dans le tableau ($elements)
    };
    echo "</select>"; //On ferme la balise HTMl select
};

alimenterListeDeroulante($elements); //On fait appel à la fonction pour générer la liste déroulante et l'afficher