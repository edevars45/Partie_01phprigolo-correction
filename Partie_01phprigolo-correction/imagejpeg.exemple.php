<?php

// Création d'une image vide 150x150
$image = imagecreatetruecolor(150, 150);

// Couleur de fond : bleu clair
$bleu = imagecolorallocate($image, 100, 149, 237);
imagefilledrectangle($image, 0, 0, 150, 150, $bleu);

// Définir le type MIME pour afficher une image JPEG
header('Content-Type: image/jpeg');

// Génération de l'image JPEG (affichée dans le navigateur)
imagejpeg($image);

// Génération de l'image JPEG (enregistré dans un fichier)
imagejpeg($image, 'imagejpeg_test.jpg');

// Libération de la mémoire
imagedestroy($image);