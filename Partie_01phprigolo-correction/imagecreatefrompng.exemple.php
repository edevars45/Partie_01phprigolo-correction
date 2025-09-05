<?php

// Chemin vers l'image PNG source
$fichier = 'exemple.png';

// Création de la ressource image à partir du fichier PNG
$image = imagecreatefrompng($fichier);

if ($image) {
    // Affiche l'image dans le navigateur
    header('Content-Type: image/png');
    imagepng($image);
    imagedestroy($image);
} else {
    echo "Impossible de charger l'image.";
}