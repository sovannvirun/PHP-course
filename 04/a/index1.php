<?php
$month=2;
$result="";
$year=364;
switch($month){
    case 1:
        $result="The total number of days in month = 31";
        break;
    case 2:
        
        if($year%4===0){
            $result="The total number of days in month = 29";
        }else{
            $result="The total number of days in month = 28";
        }
        break;
    case 3:
        $result="The total number of days in month = 31";
        break;
    case 4:
        $result="The total number of days in month = 30";
        break;
    case 5:
        $result="The total number of days in month = 31";
        break;
    case 6:
        $result="The total number of days in month = 30";
        break;
    case 7:
        $result="The total number of days in month = 31";
        break;
    case 8:
        $result="The total number of days in month = 31";
        break;
    case 9:
        $result="The total number of days in month = 30";
        break;  
    case 10:
        $result="The total number of days in month = 31";
        break;
    case 11:
        $result="The total number of days in month = 30";
        break; 
    case 12:
        $result="The total number of days in month = 31";
        break; 
    
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1><?=$result?></h1>
</body>
</html>