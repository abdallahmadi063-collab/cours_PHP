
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
            <label for="prenom">Entrez votre prénom</label>
            <br><input type="text" name="prenom" id="prenom"><br>
            <label for="nom">Entrez votre nom</label>
            <br><input type="text" name="nom" id="nom">
        </p>
        <input type="submit" value="Envoyer">
    </form>
    <?php if (isset($_POST["prenom"])): ?>
    <section>
        <h2>identité</h2>
        <p>Bonjours  <?= htmlspecialchars($_POST["prenom"])?> <?= htmlspecialchars($_POST["nom"])?> !</p>
    </section>
    <?php endif; ?>
</body>

</html>