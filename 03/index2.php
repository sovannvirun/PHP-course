<?php
$average=80;
$grade="";
$description="";
if($average>90){
    $grade="A";
    $description="Excellent";
}else if($average>81){
    $grade="B";
    $description="Very Good";
}else if($average>71){
    $grade="C";
    $description="Good";
}else if($average>61){
    $grade="D";
    $description="average";
}else if($average>50){
    $grade="E";
    $description="Pass";
    
}else{
    $grade="F";
    $description="Fail";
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
            <th>average</th>
            <th>grade</th>
            <th>description</th>
        </tr>
        <tr>
            <td><?=$average?></td>
            <td><?=$grade?></td>
            <td><?=$description?></td>
        </tr>
    </table>
</body>
</html>