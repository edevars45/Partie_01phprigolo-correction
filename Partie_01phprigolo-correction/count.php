<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fonction <code>count()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>count()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction <code>count()</code> permet de compter le nombre d’éléments dans un tableau ou les propriétés d’un
        objet implémentant l’interface Countable. Elle retourne un entier correspondant à ce nombre.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
$animaux = array("chien", "chat", "lapin", "cheval");

$nbElements = count($animaux);

echo "Il y a " . $nbElements . " animaux dans le tableau.";
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        $animaux = array("chien", "chat", "lapin", "cheval");

        $nbElements = count($animaux);

        echo "Il y a " . $nbElements . " animaux dans le tableau.";
        ?>
    </p>
</body>

</html>