<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Superglobale <code>$_SERVER['REQUEST_URI']</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Superglobale <code>$_SERVER['REQUEST_URI']</code></h1>
    <h2>Description</h2>
    <p>
        <code>$_SERVER['REQUEST_URI']</code> contient la partie de l’URL demandée par le client, incluant le chemin et
        la chaîne de requête (query string). Elle permet d’obtenir l’URL complète relative au domaine, telle que tapée
        dans le navigateur.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
// Affiche l'URI de la requête HTTP
echo "URI demandée : " . htmlspecialchars($_SERVER['REQUEST_URI']);
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        echo "URI demandée : <strong>" . htmlspecialchars($_SERVER['REQUEST_URI']) . "</strong>";
        ?>
    </p>
</body>

</html>