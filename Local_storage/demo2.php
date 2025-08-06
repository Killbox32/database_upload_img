<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
        if(isset($_COOKIE['user'])){
            ?>
            <h1>Wellcome back to my website.</h1>
            <form action="demo2.php" method="post">
                <button type="submit" name="btn1">Clear</button>
            </form>
            <?php
        }else{
            ?>
            <form action="demo2.php" method="post">
                <button type="submit" name="btn">Cookies</button>
            </form>
            <?php
        }
    ?>
    <?php
    if(isset($_POST['btn'])){
        setcookie('user','ETEC',time() + 60);
    }
    if(isset($_POST['btn1'])){
        unset($_COOKIE['user']);
    }
    ?>
</body>
</html>