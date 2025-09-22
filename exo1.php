<h1>Partie 2 exercice 1</h1>

<p>Créer une fonction personnalisée convertirMajRouge() permettant de transformer une chaîne de 
caractère passée en argument en majuscules et en rouge</p>

<h2>Résultat</h2>

<?php

//On crée la fonction en utilisant & pour permettre de passée la variable $texte en argument
function convertirMajRouge(&$texte) {
    $texte = "Mon texte en parametre"; //On crée la variable contenant le texte souhaitais
    $texteMaj = strtoupper($texte); //On utilise la fonction prédéfinie (php) strtoupper pour mettre les lettres du $texte en majuscule
    echo "<p style='color:red'> $texteMaj</p>"; //on fait afficher la version modifié en rouge grâce à une balise p qui aura un tag style qui va utiliser la méthode css pour changer la couleur du texte comme demandé (faire attention de bien utiliser la balise p et pas span (ne fonctionne pas))
};

convertirMajRouge($texte); //On fait appel à la fonction (sans &) pour affiche le résultat demandé
?>
