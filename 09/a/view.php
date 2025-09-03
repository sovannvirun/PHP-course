<?php

$name = $_FILES['my_file']['name'];
$type = $_FILES['my_file']['type'];
$size = $_FILES['my_file']['size'];
$path = $_FILES['my_file']['tmp_name'];


echo "file name : " . $name . "<br>";
echo "file type : " . $type . "<br>";
echo "file size : " . $size . "<br>";
echo "file path : " . $path . "<br>";



?>