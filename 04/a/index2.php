<?php
$number=20;
$result=0;
switch($number % 2){
    case 0:
        
            $result="Event Number";
        break;
    case 1 :
       
            $result="Odd Number";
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