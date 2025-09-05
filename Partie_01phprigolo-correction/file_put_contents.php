<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Fonction <code>file_put_contents()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>file_put_contents()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction <code>file_put_contents()</code> permet d’écrire une chaîne de caractères dans un fichier. Si le
        fichier n’existe pas, il est créé. Si le fichier existe, son contenu est écrasé sauf si on utilise le drapeau
        <code>FILE_APPEND</code> pour ajouter du texte à la fin.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
$nomFichier = 'exemple.txt';
$contenu = "Ceci est un texte ajouté avec file_put_contents().\n";

file_put_contents($nomFichier, $contenu);

echo "Le contenu a été écrit dans le fichier.";
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        $nomFichier = 'exemple.txt';
        $contenu = "Ceci est un texte ajouté avec file_put_contents().\n";

        file_put_contents($nomFichier, $contenu);

        echo "Le contenu a été écrit dans le fichier.";
        ?>
    </p>
</body>

</html>