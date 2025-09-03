<?php
    // function no parameter:
    function hello(){
        echo "Hello function !!";
    }

    //function with parameter:
    function sayhello($name){
        echo "Hello ". $name;
    }

    //return function : 
    function addTwoNumber($numer1, $numer2){
        return $numer1 + $numer2;
    }

    //
    $minus = function($numer1, $numer2){
        return $numer1 - $numer2;
    };
    
    //variable_lenght argument
    function sum(...$numbers) {
        $acc = 0;
        foreach ($numbers as $n) {
            $acc += $n;
        }
        return $acc;
    }

    //build in function
    $str = "Hello, World!";
    echo strlen($str) . "<br>";
    $maximum = max(12,30,44); 
    echo $maximum;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1> <?= hello(); ?></h1>
    <h1> <?= sayhello("Dara") ?></h1>
    <h1> <?= sayhello("Socheata") ?></h1>
    <h1> <?= addTwoNumber(10, 20) + 100 ?>
    <h1> <?= $minus(30,4) ?> </h1>
    <h1> <?= sum(12,34,55,66,100) ?> </h1>
    <h1> <?= sum(12,34,55,66,100,10,33,444,555,66) ?> </h1>

</body>
</html>