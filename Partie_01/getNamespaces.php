<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Méthode <code>SimpleXMLElement::getNamespaces()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Méthode <code>SimpleXMLElement::getNamespaces()</code></h1>
    <h2>Description</h2>
    <p>
        La méthode <code>getNamespaces()</code> de la classe <code>SimpleXMLElement</code> permet d'obtenir tous les
        espaces de noms (namespaces) déclarés dans un document XML. Elle retourne un tableau associatif des préfixes et
        leurs URI.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
$xmlString = '&lt;root xmlns:h="http://www.w3.org/TR/html4/" xmlns:f="http://www.w3schools.com/furniture"&gt;
    &lt;h:table&gt;
        &lt;h:tr&gt;
            &lt;h:td&gt;Cellule&lt;/h:td&gt;
        &lt;/h:tr&gt;
    &lt;/h:table&gt;
&lt;/root&gt;';

$xml = new SimpleXMLElement($xmlString);

$namespaces = $xml->getNamespaces();

foreach ($namespaces as $prefix => $uri) {
    echo "Préfixe : $prefix → URI : $uri&lt;br&gt;";
}
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        $xmlString = '<root xmlns:h="http://www.w3.org/TR/html4/" xmlns:f="http://www.w3schools.com/furniture">
            <h:table>
                <h:tr>
                    <h:td>Cellule</h:td>
                </h:tr>
            </h:table>
        </root>';

        $xml = new SimpleXMLElement($xmlString);

        $namespaces = $xml->getNamespaces(true);

        foreach ($namespaces as $prefix => $uri) {
            echo "Préfixe : " . htmlspecialchars($prefix) . " → URI : " . htmlspecialchars($uri) . "<br>";
        }
        ?>
    </p>
</body>

</html>