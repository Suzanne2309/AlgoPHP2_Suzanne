<h1>Partie 2 exercice 13</h1>

<p>Comme nous l’avons vu à l’exercice précédent, les var_dump() vont nous servir à débugger. Mais l’affichage peut-être un peu chaotique.
    Afin de l’améliorer nous allons utiliser un outil bien pratique : Xdebug</p>

<h2>Résultat</h2>

<?php

$array = ["Texte 1", "Texte 2", "Texte 3", 1000, 100.5, true, ["Texte 4", "Texte 5"]];
var_dump($array);

//ça marche, après avoir trouvé le bon fichier auquel ajouter l'extension (dnas mon fichier, j'ai php.ini-developpement ; php.ini-production, il fallait que je modifie dans le fichier php (qui est le php.ini système))