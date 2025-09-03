<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        td{
            padding: 10px;
        }
        .color-black{
            background-color: black;
        }
    </style>
</head>
<body>
    <table align="left" border="1">
        <?php
        for($i=1;$i<=8;$i++){
            echo "<tr>";
            for($j=1;$j<=8;$j++){
                $col=$i+$j;
                if($col%2===0){
                    echo "<td class ='color-black'>";
                    echo "/td";
                }
                else{
                    echo "<td class='color-white'>";
                    echo "</td>";
                }
            }
            echo "<tr>";
        }
        ?>
    </table>
</body>
</html>