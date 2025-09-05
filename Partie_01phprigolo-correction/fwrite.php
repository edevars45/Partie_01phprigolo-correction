<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Fonction <code>fwrite()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>fwrite()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction <code>fwrite()</code> en PHP permet d’écrire des données dans un fichier ouvert avec
        <code>fopen()</code>. Elle prend en paramètre un pointeur de fichier et la chaîne de caractères à écrire.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
$nomFichier = 'exemple.txt';

// Ouvre le fichier en mode écriture (écrase le contenu existant)
$fichier = fopen($nomFichier, 'w');

if ($fichier) {
    $texte = "Ceci est un test d'écriture avec fwrite().\n";
    fwrite($fichier, $texte);
    fclose($fichier);
    echo "Le texte a été écrit dans le fichier.";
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
            $texte = "Ceci est un test d'écriture avec fwrite().\n";
            fwrite($fichier, $texte);
            fclose($fichier);
            echo "Le texte a été écrit dans le fichier.";
        } else {
            echo "Impossible d'ouvrir le fichier.";
        }
        ?>
    </p>
</body>

</html>