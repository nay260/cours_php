<?php

    http://localhost/cours_php/exercice9.php/exemple_get.php?nom=Doe
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        if (isset($_GET["nom"])) {
            echo htmlspecialchars($_GET[ "nom"]);
    
        } else {
            echo "le parametre nom n'est pas present  dans l'url";
        }
    ?>
    
</body>
</html>