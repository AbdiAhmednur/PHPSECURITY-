<?php

// hide errors from output 
ini_set('display_errors', 0); 
ini_set('display_startup_errors', 0); 

// log errors instead

ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/logs/php-error.log'); 


$var = "Abdirahman"; 

echo $var; 

// in production, you should log errors instead of displaying them to the users

?>