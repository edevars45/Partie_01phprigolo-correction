<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Méthode <code>DateTime::diff()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Méthode <code>DateTime::diff()</code></h1>
    <h2>Description</h2>
    <p>
        La méthode <code>diff()</code> de la classe <code>DateTime</code> permet de calculer la différence entre deux
        objets DateTime. Elle retourne un objet <code>DateInterval</code> qui décrit cette différence (en années, mois,
        jours, etc.).
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
$date1 = new DateTime("2025-07-03");
$date2 = new DateTime("2024-12-25");

$diff = $date1->diff($date2);

echo "Différence : " . $diff->format('%y années, %m mois, %d jours');
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        $date1 = new DateTime("2025-07-03");
        $date2 = new DateTime("2024-12-25");

        $diff = $date1->diff($date2);

        echo "Différence : " . $diff->format('%y années, %m mois, %d jours');
        ?>
    </p>
</body>

</html>