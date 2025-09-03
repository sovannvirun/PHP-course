<?php
echo"<h1> For Loop:</h1>";
for($i=0;$i<10;$i++){
    echo"<p>Hello php</p>";
}
echo"<h1>For EachLoop</h1>";
$color=["Red","black","yellow"];
foreach($color as $col){
    echo"<P>".$col."</P>";
}

for ($row=0;$row<2;$row++){
    echo "Row" .$row+1 .":";
    for($column =0;$column<5;$column++){
        echo "*";
    } 
    echo "<br>";
}

?>

