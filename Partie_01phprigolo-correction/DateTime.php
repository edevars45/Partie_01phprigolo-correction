<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classe <code>DateTime</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Classe <code>DateTime</code></h1>
    <h2>Description</h2>
    <p>
        La classe <code>DateTime</code> permet de représenter une date et une heure en PHP de manière orientée objet.
        Elle offre de nombreuses méthodes pour manipuler les dates, comme ajouter des intervalles, formater la date,
        comparer des dates, etc.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
// Création d'un objet DateTime avec la date actuelle
$date = new DateTime();

// Affichage de la date formatée
echo $date->format('d/m/Y H:i:s');
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        $date = new DateTime();
        echo $date->format('d/m/Y H:i:s');
        ?>
    </p>
</body>

</html>