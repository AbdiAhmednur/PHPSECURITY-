<?php

session_start();

require_once "conn.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get the submitted form data
    $username = trim($_POST["username"] ?? "");  //admin 
    $password = $_POST["password"] ?? "";     // anything' or 'x'='x which is a harmful password that can be used to gain access to the admin dashboard. It is also a bolean expression that can be used to bypass the login form and gain access to the admin dashboard. 

    // 'x' = 'x' is a true condition that can be used to bypass the query and login form and gain access to the admin dashboard.

    // Check for empty fields
    if ($username === "" || $password === "") {

        echo "Please enter your username and password.";

    } else {

         // Find the user in the database
           $stmt = $pdo->prepare(
           "SELECT id, username, password FROM `user` WHERE username = :username" ); // this is a prepared statement that prevents SQL injection attacks. 

        $stmt->execute([
        ":username" => $username,
        ":password" => $password
         ]);

       // $stmt = $pdo->query("SELECT * FROM users WHERE name='$name' AND password='$password'"); 
       // $stmt->execute(); // this is bad code so do not use this 

        // Retrieve the user's details
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Compare passwords (localhost practice only)
        if ($user && $password === $user["password"]) {

            // Generate a new session ID
            session_regenerate_id(true);

            // Store the user's ID in the session
            $_SESSION["user_id"] = $user["id"];

            header("location: send-money.php"); 
            exit;

        } else {

            echo "Incorrect username or password.";

        }
    }
}

// always hash your password before storing it in the database. Use password_hash() function to hash the password and 
// password_verify() function to verify the passwords 

// some hackers may add add a script to your login page and steal the password and username from the user. 
// they may use harmful username and passwords to gain access to the admin dashboard. 


// the correct way is to use prepared statments with bond parameters to prvent SQL injection attacks. In PHP, PDO makes this safe.



?>






<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login </title>
</head>
<body>
  
<form action="login.php" method="POST">

    <input
        type="text"
        name="username"
        placeholder="Username"
        autocomplete="username"
        required
    >

    <input
        type="password"
        name="password"
        placeholder="Password"
        autocomplete="current-password"
        required
    >

    <button type="submit">Login</button>

</form>


</body>
</html>