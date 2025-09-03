<?php

$FullName="Chan Dara";
$Gender="Male";
$University="Rupp";
$Address="Phnom Penh"

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>this is my information</p>
    <p>Full Name: <?php echo $FullName?></p>
    <p>Gender:<?= $Gender?></p>
    <p>University: <?= $University?></p>
    <p>Address: <?= $Address?></p>
</body>
</html>