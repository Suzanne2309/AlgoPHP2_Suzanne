<h1>Partie 2 exercice 4</h1>

<p>A partir de l’exercice 2, ajouter une colonne supplémentaire dans le tableau HTML qui contiendra 
le lien hypertexte de la page Wikipédia de la capitale (le lien hypertexte devra s’ouvrir dans un 
nouvel onglet et le tableau sera trié par ordre alphabétique de la capitale).</p>

<h2>Résultat</h2>

<?php
//On reprend les variables et la fonction de l'exercice 2
$capitales = [
    "France"=>"Paris",
    "Allemagne"=>"Berlin",
    "USA"=>"Washington",
    "Italie"=>"Rome",
    "Espagne"=>"Madrid"];

ksort($capitales);

function afficherTableHTML($capitales) {
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>PAYS</th><th>CAPITALE</th><th>Lien Wiki</th></tr>"; //On ajoute le th Lien Wiki
    forEach($capitales as $pays => $ville) {
        echo "<tr>";
        $paysMaj = strtoupper($pays);
        echo "<td>" . $paysMaj . "</td>";
        echo "<td>" . $ville . "</td>";
        echo "<td>" . "<a href='https://fr.wikipedia.org/wiki/$ville'>Lien</a>" . "</td>"; //On ajoute la colone du lien wiki, en ajoutant la balise HTML a (balise Hyperlink) mais en modifiant la dernière partie du lien qui indique de base le pays par la variable $ville pour que à chaque boucle le lien s'adapte au pays (la clé) de la ligne
        echo "</tr>";
    }
    echo "</table>";
}

afficherTableHTML($capitales);