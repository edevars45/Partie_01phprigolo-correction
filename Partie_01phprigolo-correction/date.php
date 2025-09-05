<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fonction <code>date()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>date()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction <code>date()</code> formate une date/heure locale et permet de retourner la date actuelle sous un
        format spécifique. Elle accepte comme argument un format de chaîne qui détermine la façon dont la date sera
        affichée.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
// Format : jour/mois/année heure:minute
$aujourdhui = date("d/m/Y H:i");

echo "Date et heure actuelles : " . $aujourdhui;
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        // Format : jour/mois/année heure:minute
        $aujourdhui = date("d/m/Y H:i");
        echo "Date et heure actuelles : " . $aujourdhui;
        ?>
    </p>
</body>

</html>