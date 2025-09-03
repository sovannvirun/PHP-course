<?php
$year=8;
if($year%4==0){
    echo '<p>this year is leap year</p>';
}else{
    echo'<p>this year is not leap year</p>';
}

$num1=4;
$num2=9;
if($num1==$num2){
    echo'the both number are equal';
}else if ($num1>$num2){
    echo'maximum=  ' .  $num1;
}else if($num2>$num1){
    echo'maximum=  '. $num2
;}



$numberCheck=5;
if ($numberCheck==0){
    echo'Number=0';
}else if($numberCheck>0){
    echo'Positive Number';
}else if($numberCheck<0){
    echo'Negative Number';
}   

?>
