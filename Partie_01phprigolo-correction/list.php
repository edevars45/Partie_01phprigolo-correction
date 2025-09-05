<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Fonction <code>list()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>list()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction (constructeur) <code>list()</code> permet d’assigner rapidement plusieurs variables à partir d’un
        tableau. Elle assigne les variables dans l’ordre des éléments du tableau.
        Il est aussi possible d'utiliser la notation raccourci avec des crochets (<code>[]</code>).
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
$coordonnees = ['Paris', 48.8566, 2.3522];

list($ville, $latitude, $longitude) = $coordonnees;
// [$ville, $latitude, $longitude] = $coordonnees; // Syntaxe raccroucie

echo "Ville : $ville&lt;br&gt;";
echo "Latitude : $latitude&lt;br&gt;";
echo "Longitude : $longitude&lt;br&gt;";
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        $coordonnees = ['Paris', 48.8566, 2.3522];

        list($ville, $latitude, $longitude) = $coordonnees;
        // [$ville, $latitude, $longitude] = $coordonnees; // Syntaxe raccroucie
        
        echo "Ville : " . htmlspecialchars($ville) . "<br>";
        echo "Latitude : " . htmlspecialchars($latitude) . "<br>";
        echo "Longitude : " . htmlspecialchars($longitude) . "<br>";
        ?>
    </p>
</body>

</html>