<?php
$productList = [
    [
        "id"=> 1,
        "name" => "Product 1",
        "image" => "./download.jpeg",
        "describtion" => "Luxiry watch",
        "price" => "$19.99"     
    ],
    [
        "id" => 2,
        "name" => "Product 2",
        "image" => "./download_2.jpeg",
        "describtion" => "Luxiry watch color black",
        "price" => "$29.99"
    ]
];
if(!isset($_GET['id'])){
    echo "Product No Found";
    exit();
}
$pro_id= isset($_GET['id'])? intval($_GET['id']):0;




?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
 <?php   foreach($productList as $pro):?>
    <?php if ($pro['id']===$pro_id):?>
        <div>
             <div>

                 <img src= <?= $pro['image'] ?> alt="">
                 <div>
                    <button>Add to cart</button>
                    <button>Favorite</button>
                 </div>
             </div>
             <div>
                <p><?= $pro['name'] ?></p>
                <p><?= $pro['price'] ?></p>
                <p><?= $pro['describtion']?></p>
             </div>
        </div> 
    <?php endif; ?> 
<?php endforeach ?>
 
</body>
</html>
