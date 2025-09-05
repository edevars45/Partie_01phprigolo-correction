<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Fonction <code>session_destroy()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>session_destroy()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction <code>session_destroy()</code> détruit la session côté serveur.
        Pour complètement supprimer la session, il faut aussi vider le tableau <code>$_SESSION</code> et supprimer le
        cookie de session côté client.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
session_start();

// Stocker des données en session
$_SESSION['user'] = 'Toto';
$_SESSION['role'] = 'admin';

echo "Avant destruction :&lt;br&gt;";
echo '&lt;pre&gt;' . print_r($_SESSION, true) . '&lt;/pre&gt;';

// Vider $_SESSION
$_SESSION = [];

// Supprimer le cookie de session
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Détruire la session côté serveur
session_destroy();

echo "Après destruction :&lt;br&gt;";
echo '&lt;pre&gt;' . print_r($_SESSION, true) . '&lt;/pre&gt;';
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        session_start();

        // Stocker des données en session
        $_SESSION['user'] = 'Toto';
        $_SESSION['role'] = 'admin';

        echo "Avant destruction :<br>";
        echo '<pre>' . print_r($_SESSION, true) . '</pre>';

        // Vider $_SESSION
        $_SESSION = [];

        // Supprimer le cookie de session
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        // Détruire la session côté serveur
        session_destroy();

        echo "Après destruction :<br>";
        echo '<pre>' . print_r($_SESSION, true) . '</pre>';
        ?>
    </p>
</body>

</html>