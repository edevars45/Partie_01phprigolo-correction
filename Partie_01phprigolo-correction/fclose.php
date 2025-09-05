<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Fonction <code>fclose()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>fclose()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction <code>fclose()</code> permet de fermer un fichier ouvert avec <code>fopen()</code>. Elle libère les
        ressources associées au fichier. Il est recommandé d'utiliser <code>fclose()</code> après avoir terminé les
        opérations de lecture ou d'écriture sur un fichier.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
$nomFichier = 'exemple.txt';

// Ouvre le fichier en mode écriture
$fichier = fopen($nomFichier, 'w');

if ($fichier) {
    fwrite($fichier, "Texte de démonstration.\n");
    fclose($fichier); // Fermeture du fichier
    echo "Le fichier a été fermé correctement.";
} else {
    echo "Impossible d'ouvrir le fichier.";
}
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        $nomFichier = 'exemple.txt';

        $fichier = fopen($nomFichier, 'w');

        if ($fichier) {
            fwrite($fichier, "Texte de démonstration.\n");
            fclose($fichier);
            echo "Le fichier a été fermé correctement.";
        } else {
            echo "Impossible d'ouvrir le fichier.";
        }
        ?>
    </p>
</body>

</html>