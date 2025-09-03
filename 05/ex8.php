<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        td{
            padding: 5px;
        }
        table{
             border-collapse: collapse; 
        }
        .color-black{
            background-color: black;
            color: white;
        }
    </style>
</head>
<body>
    <table align="left" border="1">
        
            <?php 
                for($i = 1; $i <= 10; $i++){
                    // first loop Row Next Loop collum

                    echo "<tr>";
                        for($j = 1; $j <= 5; $j++){
                            $col = $i + $j;
                            if($col % 2 == 0){
                                echo "<td class = 'color-black'>";
                                echo $j . "*" . $i . " = ". $i * $j;
                                echo "</td>";
                            }
                            else{
                                echo "<td class = 'color-white'>";
                                echo $j . "*" . $i . " = ". $i * $j;
                                echo "</td>";
                            }
                        }
                    echo "</tr>";
                        
                }
            ?>
        
    </table>
</body>
</html>