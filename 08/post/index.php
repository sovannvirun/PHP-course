<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form  method="post">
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
    <?php if(!isset($_POST['txt-username']) && !isset($_POST['txt-email'])):  ?>
        <h1>Data empty</h1>

    <!-- ប្រសិនបើ អញ្ញាត Get ទទួលបានតម្លៃ -->
    <?php else: ?>
        <table>
            <tr>
                <th>username</th>
                <th>emails</th>
            </tr>
            <tr>
                <td> <?= $_POST['txt-username'] ?> </td>
                <td> <?= $_POST['txt-email'] ?> </td>
            </tr>
        </table>
    <?php endif; ?>
    
</body>
</html>