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
    </style>
</head>
<body>
    <table align="left" border="1">
        <?php
        for($i=1;$i<=10;$i++){
            echo "<tr>";
            for($j=1;$j<=10;$j++){
                echo "<td>";
                echo $j *$i;
                echo"</td>";            
            }
            echo "<tr>";
        }
        
        ?>

    </table>
</body>
</html>