<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fonction <code>base64_decode()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>base64_decode()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction <code>base64_decode()</code> permet de décoder une chaîne encodée en base64. Ce type d'encodage est
        souvent utilisé pour transmettre des données binaires (comme des images ou des pièces jointes) dans des formats
        textuels comme les emails ou les URL.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
$chaineEncodee = "SGVsbG8gd29ybGQh"; // "Hello world!" en base64

$chaineDecodee = base64_decode($chaineEncodee);

echo $chaineDecodee;
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        $chaineEncodee = "SGVsbG8gd29ybGQh"; // "Hello world!" en base64
        $chaineDecodee = base64_decode($chaineEncodee);
        echo $chaineDecodee;
        ?>
    </p>
</body>

</html>