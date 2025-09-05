<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instruction <code>echo</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Instruction <code>echo</code></h1>
    <h2>Description</h2>
    <p>
        <code>echo</code> est une instruction en PHP utilisée pour afficher une ou plusieurs chaînes de caractères à
        l’écran. Elle ne retourne pas de valeur, mais imprime directement la sortie. C’est la façon la plus simple
        d’envoyer du texte ou des variables vers la page HTML.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
$message = "Bonjour tout le monde !";

echo $message;
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        $message = "Bonjour tout le monde !";

        echo $message;
        ?>
    </p>
</body>

</html>