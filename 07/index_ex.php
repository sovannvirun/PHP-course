<?php
echo "<br>" . "<h1> Answer exercise 1</h1>" ;
function showMessage($name=null){    
    if ($name===null){
        echo "<p>Hi There!</p>";
    }else{
        echo "<p>Hello $name </p>";
    }    
};
function Find_area_rec($l,$h){
    return $l*$h ;
};
function Find_area_circle($r){
return $r*$r*3;
} ;
function Find_area_traingle($b,$h){
    return ($b*$h)/2;
};

function findGrade($FG){
    if ($FG>=90){
        echo "<p>Grade A</p>";
    }else if ($FG>=80){
        echo "<p>Grade B</p>";
    }else if ($FG>=70){
        echo "<p>Grade C</p>";
    }else if ($FG>=60){
        echo "<p>Grade D</p>";
    }else if ($FG>=50){
        echo "<p>Grade E</p>";
    }else {
        echo "<p>Grade F</p>";
    }
}

function ConvertK_M($KM){
    return $KM/1000;
}
function ConvertKL($KL){
    return $KL*1000;
};

function exchange($money,$from="",$to=""){
 if($from=="dollar"&&$to=="reils"){
    return $money *4000;
 } else if ($from=="reils"&& $to=="dollar"){
    return $money/4000;
 } else if($from=="baht"&& $to=="reils"){
    return $money*119.414;
 }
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
    <h2><?=showMessage("Dara")?></h2>
    <h2><?=showMessage("ViChet")?></h2>
    <h2><?=showMessage()?></h2>
    <h1><?="Answer Excercise 2"?></h1>
    <h2>FAR=<?=Find_area_rec(30,10)?></h2>
    <h2>FAC=<?=number_format(Find_area_circle(3.14),2)?></h2>
    <h2>FAT=<?=Find_area_traingle(5,10)?></h2>
    <h2>Result Find Grade<?=findGrade(91)?></h2>
    <h2>Convert Km to m :2000m = <?=ConvertK_M(2000)?>km</h2>
    <h2>Convert Kmile to mile : 10kmile = <?=ConvertKL(10)?>mile</h2>
    <h2>exchange $ to R : $10=<?=exchange(10,"dollar","reils")?>R</h2>
</body>
</html>