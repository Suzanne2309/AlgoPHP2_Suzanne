<h1>Partie 2 Exercice 5</h1>

<p>Créer une fonction personnalisée permettant de créer un formulaire de champs de texte en 
précisant le nom des champs associés.</p>

<h2>Résultat</h2>

<?php

$nomsInput = [
    "Nom",
    "Prénom",
    "Ville"];

function afficherInput($nomsInput) {
    echo "<form action='/subscribe' method='post' class='info' novalidate>";
    forEach($nomsInput as $champs=>$champ) {
        echo "<label for='$champ'> $champ </label><br>";
        echo "<input type='text' name='$champ'><br>";
    };
    echo "</form>";
}

afficherInput($nomsInput);