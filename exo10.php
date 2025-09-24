<h1>Partie 2 exercice 10</h1>

<p>En utilisant l’ensemble des fonctions personnalisées crées précédemment, créer un formulaire 
complet qui contient les informations suivantes : champs de texte avec nom, prénom, adresse email, ville, sexe et une liste de choix parmi lesquels on pourra sélectionner un intitulé de formation : 
« Développeur Logiciel », « Designer web », « Intégrateur » ou « Chef de projet ».
Le formulaire devra également comporter un bouton permettant de le soumettre à un traitement 
de validation (submit).</p>

<h2>Demande de formation</h2>

<?php

$nomsInput = [
    "Nom",
    "Prénom",
    "E-mail",
    "Ville",
    "sexe",
];

//On combine les boucle forEach(champs de formulaire $nomsInput et le selector) crée précédamment et dans le echo form on ajoute le bouton submit
function afficherFormulaire($nomsInput) {
    echo "<form action='/subscribe' method='post' class='info' novalidate>";

    //Création des champs de formulaire avec cette fonction forEach
    forEach($nomsInput as $champs=>$champ) {
        echo "<label for='$champ'> $champ </label><br>"; 
        echo "<input type='text' name='$champ'><br>"; 
    };

    //Création du champ de choix pour les parcours de formation avec une balise select
    $elements = ["Développeur Logiciel", "Designer web", "Intégrateur", "Chef de projet"];
    echo "<label>Parcours de formation : </label>"; 
    echo "<select name='pf'>"; 
    forEach($elements as $options=>$option) {
        echo "<option value='$option'>$option</option>"; 
    };
    echo "</select>";

    //On met une balise html breack pour éviter que input ce met à côté du selecteur de choix
    echo "<br>";

    //Création de button submit
    echo "<input type='submit' value='Inscription'/>";

    echo "</form>"; 
}

afficherFormulaire($nomsInput);