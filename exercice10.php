<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <h1>Exemple POST</h1>
    <form action="" method="post">
        <p>
            <label for="first_name">Entrez votre prénom</label>
            <input type="text" name="first_name" id="first_name">
        </p>
        <p>
            <label for="last_name">Entrez votre nom</label>
            <input type="text" name="last_name" id="last_name">
        </p>
        <input type="submit" value="Envoyer">
    </form>
    <?php if (isset($_POST["first_name"])): ?>
    <section>
        <h2>Affichage des données</h2>
        <p>Prénom :  <?= htmlspecialchars($_POST["first_name"]) ?></p>
    </section>
    <?php endif; ?>

    <?php if (isset($_POST["last_name"])): ?>
    <section>
        <h2>Affichage des données</h2>
        <p>Prénom :  <?= htmlspecialchars($_POST["last_name"]) ?></p>
    </section>
    <?php endif; ?>
</body>
</html>