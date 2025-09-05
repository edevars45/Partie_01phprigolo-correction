<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Fonction <code>imagecreatefrompng()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>imagecreatefrompng()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction <code>imagecreatefrompng()</code> permet de créer une ressource d’image à partir d’un fichier PNG
        existant. Cette ressource peut ensuite être manipulée avec les fonctions de la bibliothèque GD (comme
        <code>imagecopy</code>, <code>imagesavealpha</code>, etc.).
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
// Chemin vers l'image PNG source
$fichier = 'exemple.png';

// Création de la ressource image à partir du fichier PNG
$image = imagecreatefrompng($fichier);

if ($image) {
    // Affiche l'image dans le navigateur
    header('Content-Type: image/png');
    imagepng($image);
    imagedestroy($image);
} else {
    echo "Impossible de charger l'image.";
}
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <strong>Remarque :</strong> Cet exemple affiche directement l'image PNG dans le navigateur. Pour que cela
        fonctionne, le code PHP doit être placé seul dans un fichier `.php` sans balises HTML autour, ou dans une
        condition qui envoie l’image uniquement si nécessaire.
    </p>

    <p>Accédez au fichier d'exemple <a href="./imagecreatefrompng.exemple.php">en cliquant ici</a>.</p>
</body>

</html>