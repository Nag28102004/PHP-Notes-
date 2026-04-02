# Numbers 
- all arithmatic values such as decimal string and infinty are numbers 

## types of Numbers 
1. Intger 
2. float 
3. Numberic String 
4. infinity
5. NaN (Not a number )

# Examples of Types of numbers
```php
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
```

# max and minimum 
- we can use max and min funciton to find maximum and minimum of numbers 

```php
    echo min(1, 5, 3, 9) . "<br>"; // 1
    echo max(1, 5, 3, 9) . "<br>"; // 9
```

# Pi 

```php
    echo pi();// pi value
```

# square root 

```php
    echo sqrt(64);// 8
```

# random number generation 
- we use the rand function to generate a number between 2 numbers 

```php
    echo rand(1,10)// random number between 1 and 10
```