<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Fonction <code>isset()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>isset()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction <code>isset()</code> permet de vérifier si une variable est définie et n’est pas <code>null</code>.
        Elle retourne <code>true</code> si la variable existe et a une valeur différente de <code>null</code>, sinon
        <code>false</code>.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
$nom = "Toto";
if (isset($nom)) {
    echo "La variable \$nom est définie.";
} else {
    echo "La variable \$nom n'est pas définie.";
}

if (isset($age)) {
    echo "La variable \$age est définie.";
} else {
    echo "La variable \$age n'est pas définie.";
}
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        $nom = "Toto";
        if (isset($nom)) {
            echo "La variable \$nom est définie.<br>";
        } else {
            echo "La variable \$nom n'est pas définie.<br>";
        }

        if (isset($age)) {
            echo "La variable \$age est définie.";
        } else {
            echo "La variable \$age n'est pas définie.";
        }
        ?>
    </p>
</body>

</html>