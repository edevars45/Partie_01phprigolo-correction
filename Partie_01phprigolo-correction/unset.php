<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Fonction <code>unset()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>unset()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction <code>unset()</code> détruit une variable, un élément de tableau ou une propriété d’objet, libérant
        ainsi la mémoire associée.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
$fruits = ["pomme", "banane", "cerise"];

echo "Avant unset : ";
print_r($fruits);

// Supprimer l'élément "banane"
unset($fruits[1]);

echo "&lt;br&gt;Après unset : ";
print_r($fruits);
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        $fruits = ["pomme", "banane", "cerise"];

        echo "Avant unset : ";
        echo '<pre>' . print_r($fruits, true) . '</pre>';

        // Supprimer l'élément "banane"
        unset($fruits[1]);

        echo "Après unset : ";
        echo '<pre>' . print_r($fruits, true) . '</pre>';
        ?>
    </p>
</body>

</html>