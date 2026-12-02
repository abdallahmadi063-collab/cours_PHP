<?php
function getPriceWithVAT( float $price, float $vat):float
{
    return $price + $price * $vat/100 ;
}
$priceWithoutVAT = 1000;
$priceWithVAT = 1200;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>rien</title>
</head>
<body>
    
    <h1>tema les taxes</h1>

    <p>
        La c'est le prix de base
        <?php echo calculerSurface(3, 3); ?> m²
    </p>

    <p>
        Salon :
        <?php echo calculerSurface(5, 4); ?> m²
    </p>
</body>
</html>