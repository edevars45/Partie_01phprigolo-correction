<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fonction <code>array_column()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>array_column()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction <code>array_column()</code> retourne les valeurs d'une colonne d'un tableau multidimensionnel,
        souvent utilisée avec des tableaux contenant des tableaux associatifs. Elle est utile pour extraire une liste de
        valeurs spécifiques.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
$utilisateurs = array(
    array(
        "id" => 1,
        "nom" => "Martin",
        "email" => "martin@example.com"
    ),
    array(
        "id" => 2,
        "nom" => "Durand",
        "email" => "durand@example.com"
    ),
    array(
        "id" => 3,
        "nom" => "Lemoine",
        "email" => "lemoine@example.com"
    )
);

$noms = array_column($utilisateurs, "nom");

foreach ($noms as $nom) {
    echo $nom . "&lt;br&gt;";
}
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        $utilisateurs = array(
            array(
                "id" => 1,
                "nom" => "Martin",
                "email" => "martin@example.com"
            ),
            array(
                "id" => 2,
                "nom" => "Durand",
                "email" => "durand@example.com"
            ),
            array(
                "id" => 3,
                "nom" => "Lemoine",
                "email" => "lemoine@example.com"
            )
        );

        $noms = array_column($utilisateurs, "nom");

        foreach ($noms as $nom) {
            echo $nom . "<br>";
        }
        ?>
    </p>
</body>

</html>