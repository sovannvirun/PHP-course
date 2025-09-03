<?php
    //variable in php :

    //syntax : $variableName = value;

    $number = 100;
    $word   = "Chandara";
    $char   = 'A';
    $floatNum = 20.34;
    $floatNum2 = 20.34;
    $total = $floatNum + $floatNum2;
    // echo "the number is " . $number  . "<br>";
    // echo "the word is " . $word;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>My information</h1>
    <p> This is number <<?php echo $number ?> </p>
    <p> This is word <?php echo $word ?> </p>
    <p> This is float number <?php echo $floatNum ?> </p>
    <p> This is float number 2 : <?= $floatNum2 ?> </p>
    <p> This is total of two number : <?php echo $total ?> </p>

</body>
</html>