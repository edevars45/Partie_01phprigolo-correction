<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Fonction <code>unlink()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>unlink()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction <code>unlink()</code> supprime un fichier du système de fichiers.
        Avant de tenter la suppression, on peut vérifier avec <code>file_exists()</code> si le fichier existe pour
        éviter les erreurs.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
$nomFichier = 'fichier_test.txt';

// Création d'un fichier temporaire
file_put_contents($nomFichier, "Contenu temporaire");

// Vérification de l'existence avant suppression
if (file_exists($nomFichier)) {
    if (unlink($nomFichier)) {
        echo "Le fichier '$nomFichier' a été supprimé avec succès.";
    } else {
        echo "Erreur lors de la suppression du fichier '$nomFichier'.";
    }
} else {
    echo "Le fichier '$nomFichier' n'existe pas.";
}
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        $nomFichier = 'fichier_test.txt';

        // Création d'un fichier temporaire
        file_put_contents($nomFichier, "Contenu temporaire");

        // Vérification de l'existence avant suppression
        if (file_exists($nomFichier)) {
            if (unlink($nomFichier)) {
                echo "Le fichier '<strong>$nomFichier</strong>' a été supprimé avec succès.";
            } else {
                echo "Erreur lors de la suppression du fichier '<strong>$nomFichier</strong>'.";
            }
        } else {
            echo "Le fichier '<strong>$nomFichier</strong>' n'existe pas.";
        }
        ?>
    </p>
</body>

</html>