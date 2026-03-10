<!-- # wap in php to add two numbers  -->
<?php
    $num1 = 10;
    $num2 = 20;
    $sum = $num1 +$num2;
    
    echo "The sum of the $num1 and $num2 is : $sum <br>";

    echo var_dump($sum),"<br>";
    echo gettype($sum),"<br>";

    $float_num1 = 10.5;
    $float_num2 = 20.5;
    $float_sum = $float_num1 + $float_num2;

    echo "the sum of the float number is $float_sum <br>";

    $username = null;
    echo $username . "<br>";
    echo gettype($username) . "<br>";
?>
