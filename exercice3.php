<?php
$score= "500";
$username = "lucas";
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
    if($score<100) {
        echo "il faut au moins 100 points pour ";
    } else{
        echo "niveau bonus atteint" .$username;
    }
?>
</body>
</html>