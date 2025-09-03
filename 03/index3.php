<?php
$total=501;
$discount="";
if ($total>500){
    $discount="20%";
}else if($total>400){
$discount="15%";
}else if($total>300){
    $discount="10%";
}else if ($total){
    $discount="5%";
}else{
    $discount="0%";
}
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
            border-collapse: collapse;text-align: start;
        }
        th,td{
            text-align: start;padding: 5px;
        }
    </style>
</head>
<body>
    <table border="1">
        <tr>
            <th>Total($)</th>
            <th>discout</th>
        </tr>
        <tr>
            <td><?=$total?></td>
            <td><?=$discount?></td>
        </tr>
    </table>
</body>
</html>