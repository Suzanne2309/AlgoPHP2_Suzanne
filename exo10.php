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


function afficherInput($nomsInput) {
    echo "<form action='/subscribe' method='post' class='info' novalidate>";
    forEach($nomsInput as $champs=>$champ) {
        echo "<label for='$champ'> $champ </label><br>"; 
        echo "<input type='text' name='$champ'><br>"; 
    };
    echo "</form>"; 
}

afficherInput($nomsInput); 

$elements = ["Développeur Logiciel","Designer web","Intégrateur", "Chef de projet"];

function alimenterListeDeroulante($elements) {
    echo "<label>Titre de civilité : </label>"; 
    echo "<select name='Mx'>"; 
    forEach($elements as $options=>$option) {
        echo "<option value='$option'>$option</option>"; 
    };
    echo "</select>"; 
};

alimenterListeDeroulante($elements);

//Création de button submit