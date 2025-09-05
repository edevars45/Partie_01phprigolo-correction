<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Méthode <code>SimpleXMLElement::children()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Méthode <code>SimpleXMLElement::children()</code></h1>
    <h2>Description</h2>
    <p>
        La méthode <code>children()</code> de la classe <code>SimpleXMLElement</code> permet d’accéder aux éléments
        enfants d’un nœud XML. Elle est couramment utilisée pour parcourir la structure d’un document XML.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
$xmlString = &lt;&lt;&lt;XML
&lt;livres&gt;
    &lt;livre&gt;
        &lt;titre&gt;Le Petit Prince&lt;/titre&gt;
        &lt;auteur&gt;Antoine de Saint-Exupéry&lt;/auteur&gt;
    &lt;/livre&gt;
    &lt;livre&gt;
        &lt;titre&gt;1984&lt;/titre&gt;
        &lt;auteur&gt;George Orwell&lt;/auteur&gt;
    &lt;/livre&gt;
&lt;/livres&gt;
XML;

$xml = new SimpleXMLElement($xmlString);

foreach ($xml-&gt;children() as $livre) {
    echo "Titre : " . $livre-&gt;titre . "&lt;br&gt;";
    echo "Auteur : " . $livre-&gt;auteur . "&lt;br&gt;&lt;br&gt;";
}
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        $xmlString = <<<XML
<livres>
    <livre>
        <titre>Le Petit Prince</titre>
        <auteur>Antoine de Saint-Exupéry</auteur>
    </livre>
    <livre>
        <titre>1984</titre>
        <auteur>George Orwell</auteur>
    </livre>
</livres>
XML;

        $xml = new SimpleXMLElement($xmlString);

        foreach ($xml->children() as $livre) {
            echo "Titre : " . $livre->titre . "<br>";
            echo "Auteur : " . $livre->auteur . "<br><br>";
        }
        ?>
    </p>
</body>

</html>