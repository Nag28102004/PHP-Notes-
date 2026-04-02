<?php
    #number :
    // 1.Intger 
    // 2.float 
    // 3. Numeric String
    // 4. Infinity 
    // 5. NaN (Not a Number)

    // define a integer and float in php 
    $roll_no = 101; // integer
    $price = 99.99; // float

    $age = "20"; // numeric string
    
    echo is_int($roll_no) . "<br>"; // 1 (true)
    echo is_float($price) . "<br>"; // 1 (true)
    echo is_numeric($age) . "<br>"; // 1 (true)

    $finiteno = 56;
    $infinity = 1.3e412443;
    
    echo var_dump(is_finite($finiteno))// finite number
     . "<br>";
    echo var_dump(is_infinite($infinity))// infinity
     . "<br>";
    
     $num = 33.3333333;
     echo intval($num) . "<br>"; // 33
     echo abs(-5) . "<br>"; // 5
     echo round($num) . "<br>"; // 33

     // min and max 
     echo min(1, 5, 3, 9) . "<br>"; // 1
     echo max(1, 5, 3, 9) . "<br>"; // 9

     echo PHP_INT_MAX . "<br>"; // maximum integer value
     echo PHP_INT_MIN . "<br>"; // minimum integer value
     echo PHP_INT_SIZE . "<br>"; // size of integer in bytes

     echo pi() ."<br>"; // value of pi
     echo sqrt(16) . "<br>"; // 4
     
     //todo :generate random number in b/w 1 to 6 
?>