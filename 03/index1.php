<?php
$number=11;
$checkNumber="";
if ($number %2===0){
    $checkNumber="Event Number";
}
else{
    $checkNumber="odd Number";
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
            <th>Number</th>
            <th>Result</th>
        </tr>
        <tr>
            <td><?=$number?></td>
            <td><?=$checkNumber?></td>
        </tr>

    </table>
</body>
</html>