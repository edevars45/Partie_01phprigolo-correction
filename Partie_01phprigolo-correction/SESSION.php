<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>superglobale <code>$_SESSION[]</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>superglobale <code>$_SESSION[]</code></h1>
    <h2>Description</h2>
    <p>
        <code>$_SESSION</code> est une superglobale utilisée pour stocker des données persistantes entre différentes
        pages lors d’une session utilisateur. Elle nécessite d'appeler <code>session_start()</code> avant toute
        manipulation.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
session_start();

// Stocker une valeur dans la session
$_SESSION['utilisateur'] = 'Toto';

// Lire la valeur stockée
echo "Utilisateur connecté : " . $_SESSION['utilisateur'];
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        session_start();

        // Stocker une valeur dans la session
        $_SESSION['utilisateur'] = 'Toto';

        // Lire la valeur stockée
        echo "Utilisateur connecté : <strong>" . htmlspecialchars($_SESSION['utilisateur']) . "</strong>";
        ?>
    </p>
</body>

</html>