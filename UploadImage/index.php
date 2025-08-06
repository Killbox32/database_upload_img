<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="index.php" method="post" enctype="multipart/form-data">
        <input type="file" name="img">
        <button type="submit" name="btnSub" >Up Load</button>
    </form>
</body>
<?php
    if(isset($_POST['btnSub'])){
        $file = $_FILES['img'];
        include 'db.php';
        $file_name = $file['name'];
        $query_insert = "INSERT INTO tbl_img(name) VALUES ('$file_name') ";
        $query_insert_run = mysqli_query($conn,$query_insert);
        if($query_insert_run){
            echo "Insert Sucess";
        }
    }
    print_r($file);
    $target = './upload/'. basename($file['name']);
    if(move_uploaded_file($file['tmp_name'], $target)){
        echo "Upload Successfuly...";
    }else{
        echo "Error Code" . $file['error'];
    }
?>
</html>