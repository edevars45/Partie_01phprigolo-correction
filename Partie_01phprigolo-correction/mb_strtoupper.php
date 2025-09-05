<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>mb_strtoupper()</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>mb_strtoupper()</h1>
    <h2>Description</h2>
    <p>
        La fonction <code>mb_strtoupper()</code> convertit une chaîne de caractères en majuscules en tenant compte de
        l’encodage multioctet (comme UTF-8), ce qui permet de gérer correctement les caractères accentués.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
$texte = "Bonjour à tous, ça va ?";
$texteMajuscules = mb_strtoupper($texte, 'UTF-8');

echo $texteMajuscules; // Affiche: BONJOUR À TOUS, ÇA VA ?
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        $texte = "Bonjour à tous, ça va ?";
        $texteMajuscules = mb_strtoupper($texte, 'UTF-8');
        echo $texteMajuscules;
        ?>
    </p>
</body>

</html>