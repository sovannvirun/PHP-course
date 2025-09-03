<?php
echo "<p> Exercise 1</p>";
for ($i=1; $i<51;$i++){
    echo  $i.",";
}
echo "<p> Exercise 2</p>";
for($a=100;$a>=1;$a--){
    echo $a.", ";
}
echo"<p> Exercise 4</p>";
for($b=1;$b<101;$b++){
    if ($b%2===0){
        echo $b . ",";
    }
}
echo"<p> Exercise 5</p>";
for($c=1;$c<101;$c++){
    if ($c%2!==0){
        echo $c . ",";
    }
}
echo"<p> Exercise 6</p>";
$sum=0;
for($d=1;$d<10;$d++){
    $sum=$sum+$d;

}
echo "Sum= " .$sum;

echo"<p> Exercise 7</P>";
$total=0;
for($e=1;$e<10;$e++){
    if($e%2==0){
        $total=$total+$e;
    }
}
echo"Sum =" .$total;

echo "<p>Exercise 8</p>";
$total8=0;
for($f=1;$f<10;$f++){
    if($f%2!==0){
        $total8=$total8+$f;
    }
}
echo "Total8=  " .$total8;

?>