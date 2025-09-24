<h1>Partie 2 exercice 11</h1>

<p>Ecrire une fonction personnalisée qui affiche une date en français (en toutes lettres) à partir d’une chaîne de caractère représentant une date.</p>

<h2>Résultat</h2>

<?php

//On crée la function personnalisé pour afficher la date donnée (en chiffre) en version française (en lettres)
function formaterDateFr($dateString) { //On aurait pu écrire autrement (string $variable): string pour détecter les erreurs potentiel (string $variable) et pour renforcer la sécurité sortie (:string) et cela semble être une bonne rpatique, mais n'étant pas sûr d'avoir compris complètement, je préfère appronfondir avant d el'utiliser
    $date = new DateTime($dateString); //On crée la variable date qui utilise new DateTime, cette fonction prédéfinie va permettre de créer un nouveau objet (DateTime) qui encapsule notre chaîne de date à l'intérieur. C'est importnat pour la suite où l'on utilisera IntlDateFormatter qui accepte l'objet DateTime mais pas une simple string
    $formatFr = new IntlDateFormatter('fr_FR', IntlDateFormatter::LONG, IntlDateFormatter::NONE); //On crée la variable qui va permettre de formater notre variable date par la suite. Pour cela on crée un nouveau IntlDateFormatter (par défaut il prendrais la version US), en lui indiquant notre localisation souahaité (fr_FR), que pour la date nous voulons un format long (il va mettre le mois en toutes lettres dans notre situation) et comme normalement il y a aussi l'horaire, ici nous indiquont qu'il 'ny a pas d'horaire à formater
    return $formatFr->format($date); //Ici return va permettre de dire au formateur ($formatFR) de modifier notre string initiale à travers de l'objet DateTime ($date) qui l'a encapsuler et donc de retourner le résultat modifié
};

echo formaterDateFr("2018-02-23");