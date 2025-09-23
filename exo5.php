<h1>Partie 2 Exercice 5</h1>

<p>Créer une fonction personnalisée permettant de créer un formulaire de champs de texte en 
précisant le nom des champs associés.</p>

<h2>Résultat</h2>

<?php
//On crée la variable contenant les champs que l'on veut générer
$nomsInput = [
    "Nom",
    "Prénom",
    "Ville"];

//On crée la fonction personnalisé qui va permettre de créer le formulaire et d'accéder à la variable du tableau associatif ($nomsInput) pour adapter ensuite aux clés
function afficherInput($nomsInput) {
    echo "<form action='/subscribe' method='post' class='info' novalidate>"; //On commence par créer le formulaire avec la balise HTML form et les tags correspondant dont novalidate puisque on veut pas collecter des informations
    //La boucle forEach va permettre d'accéder à la variable $nomsInput pour qu'à chaque valeur un label et input soit crée et adapté à la valeur correspondant
    forEach($nomsInput as $champs=>$champ) {
        echo "<label for='$champ'> $champ </label><br>"; //Ici on crée le label du champ (br) permet un saut à la ligne
        echo "<input type='text' name='$champ'><br>"; //Ici on crée le champ input
    }; //La boucle forEach va donc générer un label et un input pour chaque valeur de $nomInput
    echo "</form>"; //On ferme le formulaire
}

afficherInput($nomsInput); //On fait appel à la fonction pour créer le forme et l'afficher 