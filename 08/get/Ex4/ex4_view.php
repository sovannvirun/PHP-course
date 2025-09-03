<?php
if(!isset($_GET['PN'])&&!$_GET['QTY']){
    echo"Data No Found";
    exit();
}
$PL=[
    [
        "name"=>"iphone",
        "price"=>25,
    ],
    [
        "name"=>"LG",
        "price"=>15,
    ],
    [
        "name"=>"samsung",
        "price"=>35,
    ],
    [
        "name"=>"oppo",
        "price"=>55,
    ],
];
echo "Order Summury "."<br>";
foreach($PL as $pro){
    if($pro['name']===$_GET['PN']){
        echo"Product Name: ". $pro['name']."<br>";
        echo"Unit Price: $". $pro['price']."<br>";
        echo"Quantity: ". $_GET['QTY']."<br>";
        echo"Total Price : ". $_GET['QTY']*$pro['price']."<br>";
    }
}
?>