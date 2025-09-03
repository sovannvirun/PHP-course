<?php
echo "<h2>Answer Excercise 1</h2>";
$fruits=['Apple',' Banana',' Orange', 'Mango', 'Strawberry'];
print_r($fruits);
echo "<br>". "items in array" .count($fruits);
echo "<br>" . "First Fruit :" . $fruits[0];
echo "<br>" . "Last Fruit :" . $fruits[count($fruits)-1];

echo " <h2> Answer Excercise 2 : Update Array</h2>";
$fruit2=['Apple','Banana','Mango'];
array_push($fruit2,'Orange','Grape');
echo implode(", ",$fruit2);
echo"<h2>Answer Exercise 3</h2>";
array_splice($fruit2,1,1);
echo implode(", ",$fruit2);

echo "<h2>Answer Exercise 4</h2>";
$student=[
    "Jonh"=>85,
    "Jane"=>92,
    "Mike"=>78,
    "Cristan"=>95,];

foreach ($student as $key =>$value){
    echo "<p>" .$key. " = " .$value. " </p>";
}
$average=array_sum($student)/count($student);
echo "<p> Average = " .$average. "</p>";
$maxStudent= max($student);
echo "<p>Top Score =" .$maxStudent.  "</p>"; 


echo "<h2> Answer exercise 5</h2>" ;
$student2=[
    "john"=>["html"=>100,"css"=>100,"php"=>75],
    "jane"=>["html"=>98,"css"=>97,"php"=>60],
    "Mike"=>["html"=>75,"css"=>77,"php"=>83],
    "Cristant"=>["html"=>67,"css"=>76,"php"=>79],
];
foreach($student2 as $stu=>$subject){
    echo "Name : " .$stu ."<br> " ;
    foreach ($subject as $sub=>$score){
        echo $sub ." = " .$score."<br>" ;
    };
    echo "<br>";
}
foreach($student2 as $stu=>$subject){
     echo "Name : " .$stu ."<br> " ;
     echo "AvScore : " .  number_format(array_sum($subject)/count($subject),2) ."<br>";     
          
};
$maximum = 0;

foreach($student2 as $stu=>$subject){
    $average = number_format(array_sum($subject)/count($subject),2);
    if($average > $maximum){
        $maximum = $average;
    }
    else{
        $maximum = $maximum;
    }
}
echo "Top score is : " . $maximum;



echo "<h2> Answer exercise 6</h2>" ;
$number=[];
for($i=0;$i<10;$i++){
    $randomnumber=rand(1,100);
    array_push($number,$randomnumber);
};
echo "Orginal array: " .implode(", ",$number)."<br>";
sort($number);
echo "asc : " . implode(",", $number ). "<br>";

rsort($number);
echo "desc : " . implode(", ",$number) . "<br>";


echo "<h2> Answer exercise 7</h2>" ;

$product=[
    [
        "name"=>"Laptop","price"=>1000,"Qty"=>5
    ],
    [
        "name"=>"Phone","price"=>600,"Qty"=>10
    ],
    [
        "name"=>"Table","price"=>300,"Qty"=>3
    ],
];

echo "<table border='1'>
<tr>
    <th>name</th>
    <th>price</th>
    <th>Qty</th>
</tr>
";
foreach ($product as $pro){
    echo "<tr>";
    foreach($pro as $pro1 => $value){
        echo "<td> $value </td>";
    }
    echo "</tr>";
}

echo"</table>";
$total=array_map(function($item){
    return $item['price']*$item['Qty'];
},$product);
print_r($total);
$totalInventory= array_sum($total);
echo "<br>" . "total inventory : " . number_format($totalInventory,) ;


echo "<h2> Answer exercise 8</h2>" ;
$number3=[45,60,23,80,15,90,30,55];
echo "Number in array : " .implode(", ",$number3)."<br>";
$filterNum= array_filter($number3,function($n){
    return $n >50;
}); print_r($filterNum);echo "<br>";

echo "Number >50 : " .implode(", ",$filterNum)."<br>";

$Dnumber=array_map(function($dn){
    return $dn*2;
},$number3);

echo "Double Number : " .implode(", ",$Dnumber)."<br>";

?>