# Datatypes 
- It refers to the form or the differnet type of data that can be used 
### Types of datatype 

#### Scalar 
- one variable stores one data
- int ,float ,string ,bool  
#### Compound 
- one variable can store multiple datas 
- array ,object 
#### Special
- they variable with external connections 
- null ,resource 

### How to check the data type 
- var_dump() -> Gives the dataype along with its value
- gettype() -> Gives only the datatype

``` php
<?php
    var_dump()  
    gettype()  
?>
```

### Int (Integer)
- Contains all the whole numbers 
``` php
<?php
    $num1 = 10;
    $num2 = 20;
    $sum = $num1 +$num2;
    
    echo "The sum of the $num1 and $num2 is : $sum <br>";
?>
```
### Float (Decimal)
- Contains all number with a floating value 
```php
<?php
    $float_num1 = 10.5;
    $float_num2 = 20.5;
    $float_sum = $float_num1 + $float_num2;

    echo "the sum of the float number is $float_sum <br>";
?>
```
### String (All text values)
- contains all the characters and sentances like "I am a orange "
- it is defined using the double quote or single quote 
```php
<?php
    $strings = "mango";

    echo $strings ,"<br>";
?>
```
### bool/ Boolean 
- contains all the true false values 
```php
<?php
    $var = true;
    
    echo $var ,"<br>";
?>
```

### Array 
### null
- Simply no value or NULL
```php
<?php
    $username = null;
    echo $username . "<br>";
    echo gettype($username) . "<br>";
?>
``` 
### resource (external resource)




