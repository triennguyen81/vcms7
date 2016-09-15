VSPassword
=====
Password handle, make password hash and verify.

---------

Usage
----------------------------
#### Creating hash password
Creating hash from an input string.
```php
    $inputPassword = "abc123";
    $hash = VSPassword::hash($inputPassword);
    echo $hash; // Hash string, 255 characters length
```
#### Verify password
Verify user's input password with an hash string if they are matched.
```php
    $inputPassword = "abc123";
    $hashString = "A hash string"; // 255 characters length
    echo VSPassword::verify($inputPassword,$hasString); // TRUE or FALSE
```
