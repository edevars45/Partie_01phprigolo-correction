<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fonction <code>array_search()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>array_search()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction <code>array_search()</code> permet de rechercher une valeur dans un tableau et retourne la première
        clé correspondante trouvée. Si la valeur n’est pas trouvée, la fonction retourne <code>false</code>.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
$couleurs = array(
    "rouge" => "#FF0000",
    "vert" => "#00FF00",
    "bleu" => "#0000FF"
);

$cle = array_search("#00FF00", $couleurs);

if ($cle !== false) {
    echo "La couleur correspondante est : " . $cle;
} else {
    echo "Valeur non trouvée.";
}
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        $couleurs = array(
            "rouge" => "#FF0000",
            "vert" => "#00FF00",
            "bleu" => "#0000FF"
        );

        $cle = array_search("#00FF00", $couleurs);

        if ($cle !== false) {
            echo "La couleur correspondante est : " . $cle;
        } else {
            echo "Valeur non trouvée.";
        }
        ?>
    </p>
</body>

</html>