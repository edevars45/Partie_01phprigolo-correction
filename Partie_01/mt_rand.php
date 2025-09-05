<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Fonction <code>mt_rand()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>mt_rand()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction <code>mt_rand()</code> génère un nombre entier pseudo-aléatoire compris entre deux bornes spécifiées
        (incluses).
        Elle utilise l’algorithme Mersenne Twister, plus performant et avec une meilleure qualité de distribution que
        <code>rand()</code>.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
// Génère un nombre aléatoire entre 1 et 100 avec mt_rand()
$nombre = mt_rand(1, 100);

echo "Nombre aléatoire entre 1 et 100 (mt_rand) : " . $nombre;
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        $nombre = mt_rand(1, 100);
        echo "Nombre aléatoire entre 1 et 100 (mt_rand) : <strong>" . $nombre . "</strong>";
        ?>
    </p>
</body>

</html>