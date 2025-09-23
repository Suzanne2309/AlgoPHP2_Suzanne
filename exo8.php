<h1>Partie 2 exercice 8</h1>

<p>Soit l’URL suivante : http://my.mobirise.com/data/userpic/764.jpg
Créer une fonction personnalisée permettant d’afficher l’image N fois à l’écran.</p>

<h2>Résultat</h2>

<?php
$url = "http://my.mobirise.com/data/userpic/764.jpg"; //On crée la variable url contenant le lien de l'image

function repeterImage($url, $n) { //On crée notre fonction personnalisé contenant la loop for pour la répétition il faut transformer n en paramètres sinon le logiciel ne comprendra pas en tant que variable (sans $)
    for ($i = 1; $i <= $n; $i++) { //la loop for commence à 1 image, et elle va ajouter une image à chaque répétition et on limite les répétitions à n qui seront défninis lorsqu'on appel la fontion en-dessous
        echo "<img src='$url'>"; //Echo va affichage l'image de l'url grâce à la balise html image contenant la variable de l'url dans l'attribut src (l'attribut qui contient le chemin à chercher)
    };
};

repeterImage($url, 4); // On fait appelle à la fonction en précisant $n (ici 4 répétitions)