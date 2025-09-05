<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Fonction <code>strtoupper()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>strtoupper()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction <code>strtoupper()</code> convertit une chaîne de caractères en majuscules.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
$texte = "Bonjour tout le monde!";
$texteMajuscules = strtoupper($texte);

echo $texteMajuscules; // Affiche: BONJOUR TOUT LE MONDE!
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        $texte = "Bonjour tout le monde!";
        $texteMajuscules = strtoupper($texte);
        echo $texteMajuscules;
        ?>
    </p>
</body>

</html>