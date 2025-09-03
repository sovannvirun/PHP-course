<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./style.css">
    
</head>
<body>
    <form action="./ex2_view.php">

    <P>Select Product</P>
    <select class="box" name="productName" id="">
        <option value="empty">....</option>
        <option value="phone">phone($500)</option>
        <option value="laptop">laptop</option>
        <option value="pen">pen</option>
    </select>
    <p>QTY</p>
    <input class="box" type="number" name="Qty" id="">
    <input type="submit" value="Place Order">
    </form>
    
</body>
</html>