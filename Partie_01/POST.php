<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Superglobale <code>$_POST[]</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Superglobale <code>$_POST[]</code></h1>
    <h2>Description</h2>
    <p>
        <code>$_POST</code> est une superglobale en PHP qui contient les données envoyées via la méthode HTTP POST d’un
        formulaire HTML. Elle permet de récupérer les valeurs des champs envoyés par un formulaire.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération de la valeur du champ 'nom'
    $nom = isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : 'non défini';
    echo "Nom reçu via POST : " . $nom;
}
?&gt;

&lt;form method="post" action="">
    &lt;label for="nom"&gt;Nom :&lt;/label&gt;
    &lt;input type="text" id="nom" name="nom" required /&gt;
    &lt;button type="submit"&gt;Envoyer&lt;/button&gt;
&lt;/form&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : 'non défini';
            echo "Nom reçu via POST : " . $nom;
        } else {
            echo "Veuillez remplir le formulaire suivant.";
        }
        ?>
    <form method="post" action="">
        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom" required />
        <button type="submit">Envoyer</button>
    </form>
    </p>
</body>

</html>