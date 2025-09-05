<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Fonction <code>fread()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>fread()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction <code>fread()</code> permet de lire un nombre d'octets spécifique depuis un pointeur de fichier
        ouvert avec <code>fopen()</code>. Elle est souvent utilisée pour lire le contenu d’un fichier binaire ou texte.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
// On suppose que le fichier 'exemple.txt' existe et contient du texte

$nomFichier = 'exemple.txt';

// Ouverture en lecture ('r')
$fichier = fopen($nomFichier, 'r');

if ($fichier) {
    $taille = filesize($nomFichier); // Taille du fichier
    $contenu = fread($fichier, $taille);
    fclose($fichier);

    echo nl2br($contenu); // Affichage avec sauts de ligne HTML
} else {
    echo "Impossible d'ouvrir le fichier.";
}
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        $nomFichier = 'exemple.txt';

        if (file_exists($nomFichier)) {
            $fichier = fopen($nomFichier, 'r');
            if ($fichier) {
                $taille = filesize($nomFichier);
                $contenu = fread($fichier, $taille);
                fclose($fichier);
                echo nl2br($contenu);
            } else {
                echo "Impossible d'ouvrir le fichier.";
            }
        } else {
            echo "Le fichier 'exemple.txt' n'existe pas encore.";
        }
        ?>
    </p>
</body>

</html>