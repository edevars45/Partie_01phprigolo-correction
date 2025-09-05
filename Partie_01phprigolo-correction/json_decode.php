<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Fonction <code>json_decode()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>json_decode()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction <code>json_decode()</code> convertit une chaîne JSON en une variable PHP. Par défaut, elle retourne
        un objet PHP, mais en passant <code>true</code> en second argument, elle retourne un tableau associatif.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
$json = '{"nom":"Dupont","age":30,"ville":"Paris"}';

// Décodage en objet PHP
$obj = json_decode($json);
echo "Nom : " . $obj->nom . "&lt;br&gt;";
echo "Âge : " . $obj->age . "&lt;br&gt;";
echo "Ville : " . $obj->ville . "&lt;br&gt;";

// Décodage en tableau associatif
$tableau = json_decode($json, true);
echo "Nom (tableau) : " . $tableau['nom'] . "&lt;br&gt;";
echo "Âge (tableau) : " . $tableau['age'] . "&lt;br&gt;";
echo "Ville (tableau) : " . $tableau['ville'] . "&lt;br&gt;";
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        $json = '{"nom":"Dupont","age":30,"ville":"Paris"}';

        // Décodage en objet PHP
        $obj = json_decode($json);
        echo "Nom : " . htmlspecialchars($obj->nom) . "<br>";
        echo "Âge : " . htmlspecialchars($obj->age) . "<br>";
        echo "Ville : " . htmlspecialchars($obj->ville) . "<br>";

        // Décodage en tableau associatif
        $tableau = json_decode($json, true);
        echo "Nom (tableau) : " . htmlspecialchars($tableau['nom']) . "<br>";
        echo "Âge (tableau) : " . htmlspecialchars($tableau['age']) . "<br>";
        echo "Ville (tableau) : " . htmlspecialchars($tableau['ville']) . "<br>";
        ?>
    </p>
</body>

</html>