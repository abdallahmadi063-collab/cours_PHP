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