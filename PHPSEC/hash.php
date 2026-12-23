<?php

// md5(), sha1() are also hash passwords examples in php 
// passwordHash works very well security terms in php 


$pass = "code"; 

$// hashedPass = md5($pass);

//echo $hashedPass; 

//output 


// md5 hash c13367945d5d4c91047b3b50234aa7ab



$hashedPass = password_hash($pass, PASSWORD_DEFAULT);

$pass2 = "code1"


if (password_verify($pass, $hashedPass)) {
  
    echo "the password is correct";

} else {
    echo "wrong password";
}


echo $hashedPass; 



// best practices 

// use prepared statements 
// rate limit login 
// force strong passwords
// use HTTPS so passwords are not sent in plain text 

?>