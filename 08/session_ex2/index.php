<?php
session_start();
if(isset($_SESSION['username']) && isset($_SESSION['password'])){
    header("location:./dashboard.php");
}
?>
<?php
if(isset($_POST['username']) && isset($_POST['password'])):
?>
<?php
if($_POST['username']==="Sovann Virun" && $_POST['password']==="123"){
    header("location:./dashboard.php");
    if($_POST['remember']){
        $_SESSION['username']='Sovann Virun';
        $_SESSION['password']='123';
    }

}else{
    echo "Login Unsucess";
}
?>
<?php else: ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        <form action="" method="post">
        <label for="">username</label>
        <input type="text" name="username">
        <label for="">password</label>
        <input type="text" name="password">
        <input type="checkbox" name="remember" id="">
        <label for="">remember me</label>
        <button type="submit">Login</button>
    </form>
    </body>
    </html>
    <?php endif?>