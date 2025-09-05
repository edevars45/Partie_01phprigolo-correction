<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Superglobale <code>$_GET[]</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Superglobale <code>$_GET[]</code></h1>
    <h2>Description</h2>
    <p>
        <code>$_GET</code> est une superglobale en PHP qui contient les données passées dans l'URL via la méthode GET.
        Elle permet de récupérer les paramètres envoyés dans la chaîne de requête (query string) d'une URL.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
// Exemple d'URL : GET.php?nom=Toto

if (isset($_GET['nom'])) {
    echo "Bonjour " . htmlspecialchars($_GET['nom']) . " !";
}
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        if (isset($_GET['nom'])) {
            echo "Bonjour " . htmlspecialchars($_GET['nom']) . " !";
        } else {
            echo "Veuillez remplir le formulaire suivant.";
        }
        ?>
    <form method="get" action="">
        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom" required />
        <button type="submit">Envoyer</button>
    </form>
    </p>
</body>

</html>