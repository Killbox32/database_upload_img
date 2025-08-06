<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="demo1.php" method="post" >
    
    <input type="email" name="email" >
    <input type="password" name="pass" >
    <button type="submit"> Submit </button>

</form>

    <?php
        $email = $_POST[ 'email' ];
        $pass = $_POST[ 'pass' ];
    ?>

    <h1> <?= $email ?> </h1>
    <h1> <?= $pass ?> </h1>
    
</body>
</html>
