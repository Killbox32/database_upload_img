<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

    $n = 100;
    $sum = 0;
    for ( $i = 1; $i <= $n; $i++ ) {
        $sum += $i;

    ?>
    <span>
        <?= $i ?>
        <?php
        if ( $i < $n ) {
        ?> 
        +
        <?php
        }else { 
            ?> 
            = <?= $sum ?>
            <?php 
        }
        ?>
    </span>
    <?php
    }
    ?>
</body>
</html>