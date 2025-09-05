<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Fonction <code>filesize()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>filesize()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction <code>filesize()</code> retourne la taille d’un fichier en octets. Elle est utile pour connaître la
        taille d’un fichier avant de le lire ou de le traiter.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
$nomFichier = 'exemple.txt';

if (file_exists($nomFichier)) {
    $taille = filesize($nomFichier);
    echo "Taille du fichier : " . $taille . " octets";
} else {
    echo "Le fichier n'existe pas.";
}
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        $nomFichier = 'exemple.txt';

        if (file_exists($nomFichier)) {
            $taille = filesize($nomFichier);
            echo "Taille du fichier : " . $taille . " octets";
        } else {
            echo "Le fichier n'existe pas.";
        }
        ?>
    </p>
</body>

</html>