<?php

function surface(float $longeur, float $largeur):float
{
    return $longeur*$largeur;
}
$largeur= 10;
$longeur= 10;


 ?>
 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
 </head>
 <body>
    <p>Chambre : <?= surface($largeur, $longeur) ?> m²</p>
 </body>
 </html>