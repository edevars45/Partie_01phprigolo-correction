<?php

// Création d'une image vide de 200x100 pixels
$image = imagecreatetruecolor(200, 100);

// Remplissage de l'image avec une couleur
$blanc = imagecolorallocate($image, 255, 255, 255);
imagefilledrectangle($image, 0, 0, 200, 100, $blanc);

// Envoi de l'image au navigateur
header('Content-Type: image/png');
imagepng($image);

// Libération de la mémoire
imagedestroy($image);