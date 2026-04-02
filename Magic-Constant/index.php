<?php
    echo __DIR__ ."<br>";// gives the directory 
    echo __FILE__ . "<br>";// gives the file name with directory 
    echo __LINE__ . "<br>";// gives the executional line number 
    echo __FUNCTION__ . "<br>"; // gives the function name in which it is called if it is called outside of any function then it will return empty string
    echo __METHOD__ . "<br>"; // gives the method name in which it is called if it is called outside of any method then it will return empty string
    echo __CLASS__ . "<br>"; // gives the class name in which it is called
    echo __NAMESPACE__ . "<br>"; // gives the namespace name in which it is called if it is called outside of any namespace then it will return empty string
?>