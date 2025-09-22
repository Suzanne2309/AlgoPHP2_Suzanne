<h1>Partie 2 exercice 2</h1>

<p>Réaliser un algorithme permettant d’afficher le tableau HTML suivant (notez que le nom du pays 
s’affichera en majuscule et que le tableau est trié par ordre alphabétique du nom de pays) grâce à 
une fonction personnalisée.</p>

<h2>Résultat</h2>

<?php

$capitales = [
    "France"=>"Paris",
    "Allemagne"=>"Berlin",
    "USA"=>"Washington",
    "Italie"=>"Rome"];

ksort($capitales);

function paysMaj($capitales) {
    forEach($capitales as $pays) {
       $pays = strtoupper($key);
    }
}

function afficherTableHTML($capitales) {
    echo "<table>";
    forEach($capitales as $pays => $capitale) {
        echo "<th>Pays</th>";
        forEach($capitales as $pays) {
            echo "<tr>";
        }
        forEach($capitales as $capitale) {
            echo "<tr>";
        }
    }
}