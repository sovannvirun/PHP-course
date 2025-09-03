<?php
$cross_salary=13000000;
$tax_rate=0;
$deduction=0;

if($cross_salary>12500000){
    $tax_rate=0.2;
    $deduction=70000;
}else if ($cross_salary>8500000){
    $tax_rate=0.15;
    $deduction=60000;
}else if ($cross_salary>2000000){
    $tax_rate=0.1;
    $deduction=55000;
}else if ($cross_salary>1500000){
    $tax_rate=0.05;
    $deduction=45000;
}else{
    $tax_rate=0;
    $deduction=0;
};
$tax_amount=($cross_salary * $tax_rate)-$deduction;
$total_salary=$cross_salary-$tax_amount;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
         body{

            max-width: 500px;
            margin: 0 auto;
        }
        table{
            width: 100%;
            border-collapse: collapse;
            text-align: start;
        }
        th,td{
            text-align: start;
            padding: 5px;
        }
        
    </style>
</head>
<body>
    <table border="1">
        <tr>
            <th>cross_salary</th>
            <th>tax_rate</th>
            <th>deduction(R)</th>
            <th>tax_amount</th>
            <th>total_salary</th>
        </tr>
        <tr>
            <td><?=number_format($cross_salary,3)?></td>
            <td><?=$tax_rate *100?>%</td>
            <td><?=number_format($deduction,3)?></td>
            <td><?=number_format($tax_amount,3)?></td>
            <td><?=number_format($total_salary,3)?></td>
        </tr>
    </table>
</body>
</html>