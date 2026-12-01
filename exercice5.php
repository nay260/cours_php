<?php
$films = [
    ["titre"=> "shonen", "année"=> "2888", "réalisateur"=> "johnlemarchanddesable"],
    ["titre"=> "fairytail", "année"=> "les annes 456", "réalisateur"=> "cocolapin"],
    ["titre"=> "nayann le trop bg", "année"=> "pur produits de l annee 2005", "réalisateur"=> "mes parents"],
];
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Mes films</h1>
    <ul>
        <?php foreach ($films as $film): ?>
            <li><?= $film["titre"] ?> - <?= $film["année"] ?>  - réalisé par <?= $film["réalisateur"] ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>