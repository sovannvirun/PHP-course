<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <form action="./ex3_view.php">
    <p>Select Product</p>
    <select class="box" name="PN" id="">
        <option value="empty"></option>
        <option value="iphone">iphone</option>
        <option value="samsung">samsung</option>
        <option value="LG">LG</option>
    </select>
    <p>QTY</p>
   <input class="box" type="number" name="Q" >
   <input type="submit" value="Place Order" >
    </form>
</body>
</html>