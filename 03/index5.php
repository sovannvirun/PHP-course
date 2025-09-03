<?php
//exercise 3:

$year = 2025;
if($year % 4 == 0){
    echo '<p> this year is leap year </p>' ;
}
else{
    echo '<p> this year is not leap year</p>';
}

//exercise 4 :

$num1 = 10;
$num2 = 55;

if($num1 == $num2){
    echo 'The both number are eqauls';
}
else if($num1 > $num2){
    echo 'Maximum = ' . $num1;
}
else if($num1 < $num2){
    echo 'Maximum = ' . $num2;
}

?>