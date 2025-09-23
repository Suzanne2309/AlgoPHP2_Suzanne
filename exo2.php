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

function afficherTableHTML($capitales) {
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>PAYS</th><th>CAPITALE</th></tr>";
    forEach($capitales as $pays => $ville) {
        echo "<tr>";
        $paysMaj = strtoupper($pays);
        echo "<td>" . $paysMaj . "</td>";
        echo "<td>" . $ville . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

afficherTableHTML($capitales);