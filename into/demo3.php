<?php

$greet = " Hello world ";


function test (): void{

    $greet = "hello crush";
    $greet = " hell it";
    global $greet;
    echo $greet;

}
test();

?>