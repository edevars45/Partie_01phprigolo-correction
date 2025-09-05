<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Fonction <code>imagejpeg()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>imagejpeg()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction <code>imagejpeg()</code> permet de générer une image au format JPEG à partir d’une ressource d’image
        (créée avec <code>imagecreatetruecolor()</code> ou <code>imagecreatefromjpeg()</code>). Elle peut afficher
        l’image directement dans le navigateur ou l’enregistrer dans un fichier.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
// Création d'une image vide 150x150
$image = imagecreatetruecolor(150, 150);

// Couleur de fond : bleu clair
$bleu = imagecolorallocate($image, 100, 149, 237);
imagefilledrectangle($image, 0, 0, 150, 150, $bleu);

// Définir le type MIME pour afficher une image JPEG
header('Content-Type: image/jpeg');

// Génération de l'image JPEG (affichée dans le navigateur)
imagejpeg($image);

// Génération de l'image JPEG (enregistré dans un fichier)
imagejpeg($image, 'imagejpeg_test.jpg');

// Libération de la mémoire
imagedestroy($image);
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        Ce code génère dynamiquement une image JPEG carrée (150×150 pixels) avec un fond bleu clair. L’image est envoyée
        directement au navigateur.
    </p>

    <p><strong>Remarque :</strong> Ce code doit être exécuté dans un fichier <code>.php</code> seul, sans balises HTML
        autour, car il envoie une image binaire via l'en-tête <code>Content-Type</code>.</p>

    <p>Accédez au fichier d'exemple <a href="./imagejpeg.exemple.php">en cliquant ici</a>.</p>
</body>

</html>