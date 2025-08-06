<?php 
include './db-php';
    $query = "INSERT INTO tb_test(name,age,gender)
        VALUES (
        'ko ka',
        25,
        'Male'
        )";
    $res = mysqli_query($conn,$query);
    if($res){
        echo "Insesrt Successfuly...";
    }
?> 