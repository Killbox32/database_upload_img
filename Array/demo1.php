<?php
    $arr = array(1,2,3,4,5);
    $arr[4] = 10;
    $arr[5] = 90;
    array_push($arr,99);
    array_pop($arr);
    array_unshift($arr,168);
    array_shift($arr);
    sort($arr);
    print_r($arr);
?>