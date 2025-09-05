<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Fonction <code>session_start()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>session_start()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction <code>session_start()</code> démarre une nouvelle session ou reprend une session existante basée sur
        un identifiant de session passé via un cookie ou un paramètre URL. Elle doit être appelée avant tout envoi de
        sortie HTML.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
// Démarre la session ou reprend la session existante
session_start();

// Stocker une valeur dans la session
$_SESSION['visites'] = isset($_SESSION['visites']) ? $_SESSION['visites'] + 1 : 1;

echo "Nombre de visites sur cette page : " . $_SESSION['visites'];
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        session_start();

        // Compte le nombre de visites sur la page pendant la session
        if (isset($_SESSION['visites'])) {
            $_SESSION['visites']++;
        } else {
            $_SESSION['visites'] = 1;
        }

        echo "Nombre de visites sur cette page : <strong>" . $_SESSION['visites'] . "</strong>";
        ?>
    </p>
</body>

</html>