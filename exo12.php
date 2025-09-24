<h1>Partie 2 exercice 12</h1>

<p>La fonction var_dump($variable) permet d’afficher les informations d’une variable.
Soit le tableau suivant :
$tableauValeurs=[true,"texte",10,25.369,["valeur1","valeur2"]];
A l’aide d’une boucle, afficher les informations des variables contenues dans le tableau.</p>

<h2>Résultat</h2>

<?php

$tableauValeurs = [true,"texte",10,25.369,["valeur1","valeur2"]];

forEach($tableauValeurs as $valeur) {
    var_dump($valeur); //A chaque nouvelle boucle, une ligne va contenir la valeur et ses informations, en arrêtant la répétition de nouvelle boucle quand on aura atteint la dernière valeur du tableau
    echo "<br>"; //Breack va permettre de faire un saut à la ligne pour afficher les lignes les unes après les autres et pas toutes les valerus sur une même ligne
};