<?php
$option=3;
$result=0;
$r=3;
$w=2;
$b=4;
$h=5;
$l=6;
switch($option){
    case 1:
        $result=3.14 * $r * $r ;
        echo"Area of cycle= " . $result;
        break;
    case 2:
        $result= $l * $w ;
        echo"Retegle = " . $result;
        break;
    case 3:
        $result=0.5 * $b * $h ;
        echo"Arear of Triangle = " . $result;
        break;
}
?>