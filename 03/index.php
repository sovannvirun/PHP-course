<?php

    $name = "Don";
    $age = 10;
    $message = "";

    if($age < 7){
        $message = "Young";
    }
    else if($age < 12){
        $message = "Person";
    }
    else{
        $message = "Old";
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{

            max-width: 500px;
            margin: 0 auto;
        }
        table{
            width: 100%;
            border-collapse: collapse;
            text-align: start;
        }
        th,td{
            text-align: start;
            padding: 5px;
        }
        
    </style>
</head>
<body>
        
    <?php if($name && $age > 0 && $message): ?>
        <table border="1">
            <tr>
                <th>Name</th>
                <th>Age</th>
                <th>Message</th>
            </tr>
            <tr>
                <td> <?= $name ?> </td>
                <td> <?= $age ?> </td>
                <td><?= $message?> </td>
            </tr>
        </table>
    <?php else: ?>
        <p>empty data please input !!</p>
    <?php endif; ?>

    <a href="./index.php">Return to insert form !!</a>
      



</body>
</html>

