<?php

// Database credentials 

$host = "localhost";
$dbname = "crud";
$username = "root";
$password = "";

// Data source name 

$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

try {
    // Create a new PDO connection
    $pdo = new PDO($dsn, $username, $password);

    // Set error mode to exception
    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {

    // Handle connection errors
    die("Database connection failed.");
}

// this file should be protected and not accessible to the public. You can use .htaccess or other server configurations to restrict access to this file as it allows you to connect to the database and gain access to the admin dashboad. 


?>