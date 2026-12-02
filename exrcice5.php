<?php
$utilisateurs = [
["prenom" => "John", "nom" => "Doe"],
["prenom" => "Jane", "nom" => "Doe"],
["prenom" => "Mark", "nom" => "Spencer"],
];?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php    
    foreach ($utilisateurs as $utilisateur){ 
    echo"<p>" . $utilisateur["prenom"] . "</p>";
}
?>
</body>
</html>
