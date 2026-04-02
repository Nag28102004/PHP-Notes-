# magic Constant 
- In php there is 9 predefined constant that change value depending on where they are used 
- The  magic constant provides information about the current state of the script such as file name,dir name etc 
- The magic Constant always starts with doubel underscore (__)

## Example 
```php
1. __CLASS__
2. __DIR__
3. __FILE__
4. __FUNCTION__
5. __LINE__
6. __METHOD__
7. __NAMESPACE__
8. __TRAIT__
9. __CLASSNAME__
```
# Class 
- it is used to ge the class name inside of a class 

```php
    echo __CLASS__;
```
# DIR
- to get the directory of the file 

```php
    echo __DIR__;
```
# FILE
- To get the full path including file name 

```php
    echo __FILE__;
```
# FUNCTION 
- It is used to get the function name inside of a function 

```php
    echo __FUNCTION__;
```
# LINE 
- It is used to get the current execution line 

```php
    echo __LINE__;
```
# METHOD 
- it is used to get the method name inside of the method 

```php
    echo __METHOD__ ;
```
# NAMESPACE 
- it used inside a namespace , the namespace return 

