<?php
session_start();
$name= $_SESSION['username']? $_SESSION['username'] : "there";
$password = $_SESSION['password'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>This is my dashbord</h1>
    <p>Welcome Back <?= $name ?> </p>
    <a href="./logout.php">Log out</a>
</body>
</html>