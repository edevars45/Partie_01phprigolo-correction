<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Fonction <code>simplexml_load_file()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>simplexml_load_file()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction <code>simplexml_load_file()</code> charge un fichier XML et le convertit en un objet
        <code>SimpleXMLElement</code> pour une manipulation facile en PHP.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
// Charger un fichier XML
$xml = simplexml_load_file('exemple.xml');

if ($xml === false) {
    echo "Erreur lors du chargement du fichier XML.";
    foreach(libxml_get_errors() as $error) {
        echo "&lt;br&gt;" . htmlspecialchars($error->message);
    }
    exit;
}

// Afficher le contenu de la première entrée "livre"
echo "Titre du premier livre : " . $xml->livre[0]->titre;
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        // Exemple minimal XML à charger :
        $xmlContent = <<<XML
&lt;bibliotheque&gt;
    &lt;livre&gt;
        &lt;titre&gt;Le Petit Prince&lt;/titre&gt;
        &lt;auteur&gt;Antoine de Saint-Exupéry&lt;/auteur&gt;
    &lt;/livre&gt;
    &lt;livre&gt;
        &lt;titre&gt;1984&lt;/titre&gt;
        &lt;auteur&gt;George Orwell&lt;/auteur&gt;
    &lt;/livre&gt;
&lt;/bibliotheque&gt;
XML;

        // Chargement du fichier XML
        $xml = simplexml_load_file('exemple.xml');

        if ($xml === false) {
            echo "Erreur lors du chargement du fichier XML.";
        } else {
            echo "Titre du premier livre : <strong>" . htmlspecialchars($xml->livre[0]->titre) . "</strong>";
        }
        ?>
    </p>
</body>

</html>