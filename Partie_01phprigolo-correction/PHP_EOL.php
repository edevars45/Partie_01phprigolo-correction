<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Constante <code>PHP_EOL</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Constante <code>PHP_EOL</code></h1>
    <h2>Description</h2>
    <p>
        <code>PHP_EOL</code> est une constante pré-définie en PHP qui représente le caractère de fin de ligne propre au
        système d'exploitation sur lequel le script s'exécute. Elle est utilisée pour insérer des retours à la ligne
        dans des chaînes de caractères, en assurant la portabilité entre différents systèmes (Windows, Linux, macOS).
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
$texte = "Ligne 1" . PHP_EOL . "Ligne 2" . PHP_EOL . "Ligne 3";

echo nl2br($texte); // nl2br convertit les retours à la ligne en &lt;br&gt; pour l'affichage HTML
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        $texte = "Ligne 1" . PHP_EOL . "Ligne 2" . PHP_EOL . "Ligne 3";

        echo nl2br($texte);
        ?>
    </p>
</body>

</html>