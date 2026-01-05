<?php
    $a = 5;

    if(isset($a)){
        print_r($a);
        unset($a);
    }else{
        echo "a ko ton tai";
    }

    echo $a;
    $s = "Hello";

    var_dump($s);
?>