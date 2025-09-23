<h1>Partie 2 exercice 9</h1>

<p>Créer une fonction personnalisée permettant d’afficher des boutons radio avec un tableau de 
valeurs en paramètre ("Monsieur","Madame","Mademoiselle").</p>

<h2>Résultat</h2>

<?php

$nomsRadio = [
    "Monsieur",
    "Madame",
    "Mademoiselle"];

function afficherRadio($nomsRadio) {
    echo "<fieldset>"; //On affiche la balise fieldset qui contient la checkbox de type radio
    echo "<legend> Civilité : </legend>"; //On affiche la balise HTML legend avec le text de la légende
    forEach($nomsRadio as $champs=>$champ) { //Avec forEach, à chaque valeur du tableau la boucle va créer le champ d'option correspondant à la valeur ciblé
        echo "<input type='radio' name='$champ'/>"; //Affichage du champ de la checkbox de type radio et affichant la valeur trouver dans le tableau ($elements)
        echo "<label for='$champ'>$champ</label>"; //Affichage de la balise label, donc du nom de la valeur ciblé
        echo "<br>";
    };
    echo "</fieldset>"; //On ferme la balise HTMl fieldset
};

afficherRadio($nomsRadio);