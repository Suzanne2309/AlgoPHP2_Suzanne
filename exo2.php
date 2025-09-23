<h1>Partie 2 exercice 2</h1>

<p>Réaliser un algorithme permettant d’afficher le tableau HTML suivant (notez que le nom du pays 
s’affichera en majuscule et que le tableau est trié par ordre alphabétique du nom de pays) grâce à 
une fonction personnalisée.</p>

<h2>Résultat</h2>

<?php
//On crée la variable de tableau associatif ([]), avec les clés  (chaque clé doit être unique) et valeur correspondantes (=>)
$capitales = [
    "France"=>"Paris",
    "Allemagne"=>"Berlin",
    "USA"=>"Washington",
    "Italie"=>"Rome"];

ksort($capitales); //On utilise la fonction prédéfinie ksort pour trier dans l'ordre alpahbétique les clés

//On crée la fonction personnalisé pour afficher le tableau
function afficherTableHTML($capitales) {
    echo "<table border='1' cellpadding='5' cellspacing='0'>"; //On commence l'affichage (echo) du tableau en utilisant l'élément HTML en ajoutant les tags de style pour créer le cadre
    echo "<tr><th>PAYS</th><th>CAPITALE</th></tr>"; //On crée la ligne des titres des colones
    //On utilise la boucle forEach pour que la fonction fouille dans capitales pour afficher chaque clé avec sa valeur par ligne
    forEach($capitales as $pays => $ville) {
        echo "<tr>"; //Pour chaque ligne
        $paysMaj = strtoupper($pays);
        echo "<td>" . $paysMaj . "</td>"; //On crée une colone pour pays (clé) en Maj grâce à la fonction prédéfinie au-dessus (strtoupper)
        echo "<td>" . $ville . "</td>"; //On crée une colone pour ville (valeur)
        echo "</tr>"; //On ferme tr
    } //La boucle va donc se répéter pour créer à chaque nouvelle ligne une colone pour la clé et une pour la valeur
    echo "</table>"; //On ferme table
}

afficherTableHTML($capitales); //On fait appel à la fonction personnalisé pour afficher le tableau HTML