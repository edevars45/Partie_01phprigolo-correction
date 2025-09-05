<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Fonction <code>fopen()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>fopen()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction <code>fopen()</code> permet d’ouvrir un fichier ou une URL et retourne un pointeur de fichier,
        utilisé ensuite pour lire, écrire ou manipuler le fichier. Elle prend en paramètres le chemin du fichier et le
        mode d’ouverture (lecture, écriture, etc.).
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
$nomFichier = 'exemple.txt';

// Ouverture du fichier en mode écriture ('w')
$fichier = fopen($nomFichier, 'w');

if ($fichier) {
    fwrite($fichier, "Bonjour le monde !\n");
    fclose($fichier);
    echo "Fichier créé et écrit avec succès.";
} else {
    echo "Erreur lors de l'ouverture du fichier.";
}
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        $nomFichier = 'exemple.txt';

        // Ouverture du fichier en mode écriture ('w')
        $fichier = fopen($nomFichier, 'w');

        if ($fichier) {
            fwrite($fichier, "Bonjour le monde !\n");
            fclose($fichier);
            echo "Fichier créé et écrit avec succès.";
        } else {
            echo "Erreur lors de l'ouverture du fichier.";
        }
        ?>
    </p>
</body>

</html>