<?php
$Code=1;
$Product="T-shirt";
$Price=20.50;
$Quantity=10;
$Discooun=20;
$Total=$Quantity * $Price;
$save=$Total * 20/100;
$payment=$Total-$save;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>============ Product Invoice =============</p>
    <p>Code : <?=$Code?></p>
    <p>Product: <?=$Product?></p>
    <p>Price: $<?=$Price?></p>
    <p>Quantity: <?=$Quantity?></p>
    --------------------------------------
    <p>Total: $<?=$Total?></p>
    <p>Discount: <?=$Discooun?></p>
    <p>Saving: $<?=$save?></p>
    <p>Payment: $<?=$payment?></p>

</body>
</html>