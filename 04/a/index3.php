<?php
$option="/";
$result=0;
$number1=70;
$number2=80;

switch($option){
    case "+":
        $result=$number1+$number2;
        break;
    case "-":
        $result=$number1-$number2;
        break;
    case "*":
        $result=$number1 * $number2;
        break;
    case"/":
        $result=$number1 /$number1;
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
    <h1>Number is : <?=$result?></h1>
</body>
</html>