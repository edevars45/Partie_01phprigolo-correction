<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Fonction <code>session_unset()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>session_unset()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction <code>session_unset()</code> libère toutes les variables de session actuellement enregistrées. Cela
        vide le tableau <code>$_SESSION</code> mais ne détruit pas la session elle-même ni le cookie de session.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
session_start();

// Stocker des données en session
$_SESSION['user'] = 'Toto';
$_SESSION['role'] = 'admin';

echo "Avant session_unset() : ";
print_r($_SESSION);

// Libérer toutes les variables de session
session_unset();

echo "&lt;br&gt;Après session_unset() : ";
print_r($_SESSION);
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        session_start();

        // Stocker des données en session
        $_SESSION['user'] = 'Toto';
        $_SESSION['role'] = 'admin';

        echo "Avant session_unset() : ";
        echo '<pre>' . print_r($_SESSION, true) . '</pre>';

        // Libérer toutes les variables de session
        session_unset();

        echo "Après session_unset() : ";
        echo '<pre>' . print_r($_SESSION, true) . '</pre>';
        ?>
    </p>
</body>

</html>