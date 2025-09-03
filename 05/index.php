<?php

    echo "<h1>For loop : </h1>";

    for($i = 0; $i < 10; $i++){
        echo "<p>Hello world</p>";
    }


    //foreach
    echo "<h1>Foreach loop : </h1>";
    $colors = ["Red", "black", "yellow"];
    foreach($colors as $col){
        echo "<p>".$col."</p>";
    }

    //2D loop
    // loop : row execute 1 time , column execute n time
    for($row = 0; $row < 2; $row++)
    {//loop ខាងក្រៅ
        echo "Row " . $row + 1 .": ";


        for($column = 0; $column < 5; $column++){ //loop ក្នុង
            echo "*";
        }
        echo "<br>";

    }

    //$row = 0; $row < 2; true;
        //$col = 0 ; $col < 5; true; echo "*"; col++
        //col = 1; col < 5; true ; echo "*"
?>