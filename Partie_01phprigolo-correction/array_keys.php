<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fonction <code>array_keys()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>array_keys()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction <code>array_keys()</code> retourne toutes les clés d’un tableau, ou seulement celles correspondant à
        une valeur spécifique. Elle est utile pour extraire la liste des clés d’un tableau associatif.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
$personne = array(
    "nom" => "Dupont",
    "prénom" => "Jean",
    "âge" => 30
);

$cles = array_keys($personne);

foreach ($cles as $cle) {
    echo $cle . "&lt;br&gt;";
}
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        $personne = array(
            "nom" => "Dupont",
            "prénom" => "Jean",
            "âge" => 30
        );

        $cles = array_keys($personne);

        foreach ($cles as $cle) {
            echo $cle . "<br>";
        }
        ?>
    </p>
</body>

</html>