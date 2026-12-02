<?php
// Tableau simple
$fruits = ["Banane", "ppomme", "poire"];

//echo $fruits[1];

// Tableau associatif (clé => valeur)
$utilisateur = [
"prenom" => "John",
"nom" => "Doe"
];

//echo $utilisateur["prenom"];

$utilisateurs = [
["prenom" => "John", "nom" => "Doe"],
["prenom" => "Jane", "nom" => "Doe"],
["prenom" => "Mark", "nom" => "Spencer"],
];

foreach ($utilisateurs as $utilisateur){ 
    echo"<p>" . $utilisateur["prenom"] . "</p>";
}
?>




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
            <input type="text" name="prenom" id="prenom">
            <label for="nom">Entrez votre nom</label>
            <input type="text" name="nom" id="nom">
        </p>
        <input type="submit" value="Envoyer">
    </form>
    <?php if (isset($_POST["prenom"])): ?>
    <section>
        <h2>Affichage des données</h2>
        <p>Prénom :  <?= htmlspecialchars($_POST["prenom"]) ?></p>
        <p>nom :  <?= htmlspecialchars($_POST["nom"]) ?></p>
    </section>
    <?php endif; ?>
</body>

</html>