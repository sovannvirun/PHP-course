<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        td{
            padding: 50px;
        }
        .colorBlue{
            background-color: green;
        }
        .darkBlue{
            background-color: greenyellow;
        }
    </style>
</head>
<body>
    <table align="left" border="1">
        <?php
            for($i=1;$i<=5;$i++){
                echo "<tr>";
                for($j=1;$j<=5;$j++){
                    $col=$j;
                    if($col%2!==0){
                        echo "<td class='colorBlue'>";
                        
                    }
                    else{
                        echo "<td class='darkBlue'>";
                    }
                }
                echo"<tr>";
            }
        
        ?>
    </table>
</body>
</html>