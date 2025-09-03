<?php
$ID=10;
$Name="Thida";
$htmlScore=99;
$CssScore=100;
$jsScore=50;
$phpScore=70;
$TotalScore=$htmlScore+$jsScore+$phpScore+$CssScore;
$Average=$TotalScore/4
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>=============== Student informatio ================</p>
    <p>ID:<?=$ID?></p>
    <p>Name: <?=$Name?></p>
    <p>HTML Score: <?=$htmlScore?></p>
    <p>Css:  <?=$CssScore?></p>
    <p>JS Score:  <?=$jsScore?></p>
    <p>PHP Score: <?=$phpScore?></p>
    <P>-------------------------------</P>
    <p>Total Score:  <?=$TotalScore?></p>
    <p>Average Score:<?= $Average?></p>
</body>
</html>