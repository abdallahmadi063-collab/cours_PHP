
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
            echo "happy birthday crm " .htmlspecialchars($_GET["nom"]);
        } else {
            echo "il manque le prénom";
        }
    ?>
    
    
</body>
</html>