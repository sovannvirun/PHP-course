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