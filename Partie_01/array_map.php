<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fonction <code>array_map()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>array_map()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction <code>array_map()</code> applique une fonction de rappel à chaque élément d’un ou plusieurs
        tableaux, et retourne un tableau contenant les résultats. Elle est idéale pour effectuer des transformations sur
        les éléments d’un tableau.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
$nombres = array(1, 2, 3, 4, 5);

$carres = array_map(function($n) {
    return $n * $n;
}, $nombres);

foreach ($carres as $carre) {
    echo $carre . "&lt;br&gt;";
}
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        $nombres = array(1, 2, 3, 4, 5);

        $carres = array_map(function ($n) {
            return $n * $n;
        }, $nombres);

        foreach ($carres as $carre) {
            echo $carre . "<br>";
        }
        ?>
    </p>
</body>

</html>