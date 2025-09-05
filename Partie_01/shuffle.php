<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Fonction <code>shuffle()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>shuffle()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction <code>shuffle()</code> mélange de manière aléatoire les éléments d'un tableau.
        Elle modifie le tableau original et retourne <code>true</code> en cas de succès.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
$fruits = ["pomme", "banane", "cerise", "orange", "kiwi"];

echo "Tableau avant shuffle : ";
print_r($fruits);

shuffle($fruits);

echo "&lt;br&gt;Tableau après shuffle : ";
print_r($fruits);
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        $fruits = ["pomme", "banane", "cerise", "orange", "kiwi"];

        echo "Tableau avant shuffle : ";
        echo '<pre>' . print_r($fruits, true) . '</pre>';

        shuffle($fruits);

        echo "Tableau après shuffle : ";
        echo '<pre>' . print_r($fruits, true) . '</pre>';
        ?>
    </p>
</body>

</html>