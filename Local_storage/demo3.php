<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    if(isset($_SESSION['name'])){
        ?>
        <h1><?= $_SESSION['name']?></h1>
        <?php
    }else{
        ?>
        <h1>unknow user</h1>
        <form action="demo3.php" method="post">
            <button type="submit" name="btn">Set</button>
        </form>
        <?php
    }
    ?>
</body>
    <?php
    if(isset($_POST['btn'])){
        $_SESSION['name'] = "Dara Kok";
    }
    ?>
</html>