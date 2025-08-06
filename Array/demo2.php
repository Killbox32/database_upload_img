<?php
$arr = array(
    "name" => "etec",
    "street" => "271",
    "age" => "21",
); // ← semicolon was missing here

foreach ($arr as $key => $val3) {
    echo $key . ':' . $val3 . '<br>';
}

echo $arr['age'];
?>
