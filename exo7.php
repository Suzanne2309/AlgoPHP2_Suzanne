<h1>Partie 2 exercice 7</h1>

<p>Créer une fonction personnalisée permettant de générer des cases à cocher. On pourra préciser 
dans le tableau associatif si la case est cochée ou non.</p>

<h2>Résultat</h2>

<?php
//On crée la variable étant un tableau associatif ([]) avec les valeurs d'option pour chaque champ
$elements = ["Choix 1","Choix 2","Choix 3"];

//On crée la fonction permettant d'afficher la liste déroulante et d'afficher les valeurs du tableau $nomsInput
function genererCheckbox($elements) {
    echo "<fieldset>"; //On affiche la balise fieldset qui contient la checkbox
    echo "<legend>Faites votre choix : </legend>"; //On affiche la balise HTML legend avec le text de la légende
    forEach($elements as $champs=>$champ) { //Avec forEach, à chaque valeur du tableau la boucle va créer le champ d'option correspondant à la valeur ciblé
        echo "<input type='checkbox' name='$champ'/>"; //Affichage du champ de la checkbox et affichant la valeur trouver dans le tableau ($elements)
        echo "<label for='$champ'>$champ</label>"; //Affichage de la balise label, donc du nom de la valeur ciblé
        echo "<br>";
    };
    echo "</fieldset>"; //On ferme la balise HTMl fieldset
};

genererCheckbox($elements); //On fait appel à la fonction pour générer la liste déroulante et l'afficher