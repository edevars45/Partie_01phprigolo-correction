<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Fonction <code>imagedestroy()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>imagedestroy()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction <code>imagedestroy()</code> permet de libérer la mémoire associée à une image créée ou chargée via
        la bibliothèque GD en PHP. Elle est recommandée après avoir terminé les manipulations sur une image pour éviter
        une consommation excessive de mémoire.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
// Création d'une image vide de 200x100 pixels
$image = imagecreatetruecolor(200, 100);

// Remplissage de l'image avec une couleur
$blanc = imagecolorallocate($image, 255, 255, 255);
imagefilledrectangle($image, 0, 0, 200, 100, $blanc);

// Envoi de l'image au navigateur
header('Content-Type: image/png');
imagepng($image);

// Libération de la mémoire
imagedestroy($image);
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        Ce script génère dynamiquement une image PNG blanche de 200x100 pixels. La mémoire utilisée pour créer cette
        image est ensuite libérée grâce à <code>imagedestroy()</code>.
    </p>

    <p><strong>Remarque :</strong> Ce code doit être exécuté seul dans un fichier <code>.php</code>, sans balises HTML
        autour, car il génère une image binaire directement affichée par le navigateur.</p>

    <p>Accédez au fichier d'exemple <a href="./imagedestroy.exemple.php">en cliquant ici</a>.</p>
</body>

</html>