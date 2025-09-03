<?php
    $day = 17;
    $result = "";

    switch($day){
        case "Monday":
            $result = "Monday";
            break;
        case 2:
            $result = "Tuesday";
            break;
        case 3:
            $result = "Wednesday";
            break;
        case 4:
            $result = "Thursday";
            break;
        case 5:
            $result = "Friday";
            break;
        case 6:
            $result = "Saturday";
            break;
        case 7:
            $result = "Sunday";
            break;
        default:
            $result = "No day";
            break;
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
    <h1> <?= $result ?> </h1>
</body>
</html>