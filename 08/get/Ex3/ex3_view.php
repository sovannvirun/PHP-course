<?php
if(!isset($_GET['PN'])&&!isset($_GET['Q'])){
    echo "Data No Found";
    exit();
}
$PL=[
    [
        "name"=>"iphone",
        "price"=>300,
    ],
    [
        "name"=>"samsung",
        "price"=>250,
    ],
    [
        "name"=>"LG",
        "price"=>240,
    ],
];
echo "Order Summary" ."<br>";
foreach ($PL as $pro){
    if($pro['name']===$_GET['PN']){
        echo "Product Name: " . $pro['name']."<br>";
        echo "Unit Price :$".$pro['price']."<br>";
        echo "Quantity :". $_GET['Q']."<br>";
        echo "Total Price: " .$_GET['Q']*$pro['price'];
    }
}
?>