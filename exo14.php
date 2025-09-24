<h1>Partie 2 exercice 14</h1>

<p>En utilisant les ressources de la page http://php.net/manual/fr/book.filter.php, vérifier si une adresse e-mail a le bon format.</p>

<h2>Résultat</h2>

<?php

//On fait deux variables, chaque variable est une version d'email différent pour voir les deux cas de figures (valide vs invalid)
$email_a = 'elan@elan-formation.fr';
$email_b = 'contact@elan';


if (filter_var($email_a, FILTER_VALIDATE_EMAIL)) { //SI (fonction filter_var est une fonction prédéfinie gérant la validation d'élément) l'email passe par le filtre de validation d'email  et qu'elle est valide
    echo "Email address $email_a is considered valid.\n"; //ALORS on affiche le message d'echo 
}
echo "<br>"; //Saut à la ligne
if (filter_var($email_b, FILTER_VALIDATE_EMAIL)) { //SI (fonction filter_var est une fonction prédéfinie gérant la validation d'élément) l'email passe par le filtre de validation d'email  et qu'elle est valide
    echo "Email address $email_b is considered valid.\n"; //ALORS on affiche le message d'echo
} else {
    echo "Email address $email_b is considered invalid.\n"; //SINON l'echo affiche le message d'invalidité
};