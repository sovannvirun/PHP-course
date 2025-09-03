<?php
if (!isset($_GET['productName'])&&!isset($_GET['Qty'])){
    echo "Data Not Found";
    exit();
}

$productList=[
    [
        "name"=>"phone",
        "price"=>500,
    ],
    [
        "name"=>"laptop",
        "price"=>100,
    ],
    [
        "name"=>"pen",
        "price"=>5,
    ],

];
echo "Order Summary"."<br>";
foreach ($productList as $pro){
    if($pro['name']===$_GET['productName']){
        echo "Product Name: " . $pro['name']."<br>";
        echo "Unit Price : $" .$pro['price']."<br>";
        echo "Quantity :" . $_GET['Qty']."<br>";
        echo "Total Price :". $_GET['Qty']*$pro['price'];
    }
}
?>