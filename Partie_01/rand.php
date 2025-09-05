<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Fonction <code>rand()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>rand()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction <code>rand()</code> génère un nombre entier pseudo-aléatoire compris entre deux bornes spécifiées
        (incluses). Si aucune borne n’est fournie, elle génère un entier entre 0 et <code>getrandmax()</code>.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
// Génère un nombre aléatoire entre 1 et 100
$nombre = rand(1, 100);

echo "Nombre aléatoire entre 1 et 100 : " . $nombre;
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        $nombre = rand(1, 100);
        echo "Nombre aléatoire entre 1 et 100 : <strong>" . $nombre . "</strong>";
        ?>
    </p>
</body>

</html>