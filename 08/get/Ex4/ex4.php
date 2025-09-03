<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <form action="./ex4_view.php">
        <p>product order form get Method</p>
        <p>select Product</p>
        <select class="box" name="PN" id="">
            <option value="empty"></option>
            <option value="iphone">iphone</option>
            <option value="LG">LG</option>
            <option value="samsung">samsung</option>
            <option value="oppo">oppo</option>
        </select>
        <p>Quantity</p>
        <input class="box" type="number" name="QTY" >
        <input type="submit"  value="Place Order">
    </form>
</body>
</html>