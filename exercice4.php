<?php
  $user = [
"prenom" => "John",   
"nom" => "Doe",
"email" => "abd@gmail.com"
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Bonjour <?= $user ["prenom"] ?> <?= $user ["nom"] ?></h1>
    <p>voici ton mail : <?= $user ["email"] ?></p>
</body>
</html>