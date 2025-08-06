<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form action="isset.php" method="post" >
    
    <input type="email" name="email" >
    <input type="password" name="pass" >
    <button type="submit" name="btn" > Submit </button>

</form>

    <?php
        if( isset($_POST['btn']) ) {
            $email = $_POST['email'];
            $pass = $_POST['pass'];
            ?>

                <h1> <?= $email ?> </h1>
                <h1> <?= $pass ?> </h1>
            <?php
        }
        ?>
</body>
</html>