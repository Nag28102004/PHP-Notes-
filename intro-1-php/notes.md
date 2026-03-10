# what is web development 
Web devlopment is the process of creating application that runs on internet using web technology 
 
It includes:
1. Frontend 
2. backend 
3. database 

# component of web devlopment 

###  Frontend(client side):

- Design 
- Layout
- Database 

### Backend(Server Side)

- Runs on the server side 
- Processing data 
- handeling authenticaiton 
- connecting to the database 
- business logic 

# what is server side techonology ?

- Sever side techonology refers to programming that executes on the wev server before sending response to the client 
- The browser never sees server-side code it - only shows the output 

### why do we need server side techonology 

- Runs on sevrer 
    - Processing data 
    - Handling Authentication 
    - Connecting to database  
    - Business Logic 
    - Perform calculations securely 

### Client vs Server 

#### Client
- A Client is a device or broser that sends a request to a server 

#### Example 
- Chrome
- Brave 
-Firefox 

#### Server 
- A server is a system that 
    - Recives request 
    - processes it 
    - Sends response 

## How comunication happens
- User types domain name 
- ISP
- DNS
- web server [It handles HTTPS request]
- Server processes it 
- Servere sends response based on the request 
- Browser displays the output 

## Side note 
    URL : Uniform Resource Locator(Address of a webpage)
    HTTP : Hyper text Tranfer Protocol (Used for communication between client and server)

## Syntax

```php
<?php - opening tag
    // code 
    // ;-> to stop the execution process 
    echo // to display or print the output (echo accepts more then 1 argument  )
    print // to display or print the output  (print only accepts 1 argument )
    #single line comment 
    // single line comment 
    /*
    multiline comment 
    */
?> - closing tag 
```
# what is php

- PHP : hypertext Preprocessor

- It is a server side scripting language 
- Used to develop dynamic website/apps 
- Embedded inside html 
- Free and open source 
- Open source 
- Platform Independent 
- Support major database 
- Easy to learn language 
- Large comunity support 

## Use cases of PHP 
- Login systems 

- Form processing 
- E-comerce website 
- Content Management System (Wordpress) 
- Oline result Ports  

## Web server used for php 
- Apache

- Nginx 
- ITS 

# Variables 
- Must start with a $ 

- connot start with number 
- Case sensitive (age != Age)
- No space allowed 
- No special char (_)

```php
<?php
    # variable
    $name = "Avilash";
    print $name;
    echo "<br>";

    $_age = 20;
    echo $_age;
    // print $_age,$name; gives error print only one variable at a time
        echo "<br>";
    // , separator 
    // . concatention 

    echo "My name is ".$name." my age is ".$_age;   
?>
```

# how to embed a Html docuement in php

```php
 <?php
    echo "<h1>Orange</h1>";
?>
```

# Constant

- They are variables that cannot be changed after it is defined 
- Constant has a global scope (Can be accessed form every where in the code )

```php
<?php
    define("Myname",Avilash) // one way of defineing constant 
    const VARIABLE  = 101; // anather way of constant 
    // Myname is variable 
    // Avilash is the value 
?>
```

