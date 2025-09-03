<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form  method="get">
        <div>
            <label for="">Username</label>
            <input type="text" name="txt-username">
        </div>
        <div>
            <label for="">Email</label>
            <input type="email" name="txt-email">
        </div>
        <input type="submit">
    </form>
    <!-- ប្រសិនបើ អញ្ញាត Get មិនទទួលបានតម្លៃ -->
    <?php if(!isset($_GET['txt-username']) && !isset($_GET['txt-email'])):  ?>
        <h1>Data empty</h1>

    <!-- ប្រសិនបើ អញ្ញាត Get ទទួលបានតម្លៃ -->
    <?php else: ?>
        <table>
            <tr>
                <th>username</th>
                <th>emails</th>
            </tr>
            <tr>
                <td> <?= $_GET['txt-username'] ?> </td>
                <td> <?= $_GET['txt-email'] ?> </td>
            </tr>
        </table>
    <?php endif; ?>
    
</body>
</html>