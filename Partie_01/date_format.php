<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fonction <code>date_format()</code></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>Fonction <code>date_format()</code></h1>
    <h2>Description</h2>
    <p>
        La fonction <code>date_format()</code> permet de formater un objet <code>DateTime</code> selon un format
        spécifique. Elle est équivalente à appeler la méthode <code>format()</code> directement sur l'objet
        <code>DateTime</code>.
    </p>

    <h2>Exemple</h2>

    <h3>Code</h3>
    <pre>
&lt;?php
$date = date_create("2025-07-03 14:30:00");

$formattee = date_format($date, "d/m/Y à H:i");

echo "Date formatée : " . $formattee;
?&gt;
    </pre>

    <h3>Résultat</h3>
    <p>
        <?php
        $date = date_create("2025-07-03 14:30:00");

        $formattee = date_format($date, "d/m/Y à H:i");

        echo "Date formatée : " . $formattee;
        ?>
    </p>
</body>

</html>