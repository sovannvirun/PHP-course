<?php
$id=100;
$name="Chan thida";
$gender="male";
$workhour=500;
$RateHour=1.5;
$salary=$workhour * $RateHour;
$TaxRate=0.002;
$TaxAmout=$salary * $TaxRate;
$TotalSalary=$salary-$TaxAmout;


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>===========Employee Salary Report=============</p>
    <p>ID : <?=$id?></p>
    <p>Name: <?=$name?></p>
    <p>Gender: <?=$gender?></p>
    <p>Hour Work: <?=$workhour?>  hrs</p>
    <p>Rate/Hour:$ <?=number_format($RateHour,2)?></p>
    <p>-----------------------------------</p>
    <p>Salary: $<?=number_format($salary,2)?></p>
    <p>Tax Rate: <?=$TaxRate * 100?>%</p>
    <p>Tax Amount: $<?=number_format($TaxAmout,2)?></p>
    <p>Total Salary: $<?=number_format($TotalSalary,2)?></p>
    <P>=========================================</P>
</body>
</html>